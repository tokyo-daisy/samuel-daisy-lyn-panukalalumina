
import { useState } from 'react'
import { api, setToken, clearToken } from './api.js'

const isStaging = window.location.hostname.includes('-dev.')

const emptyProposal = {
  title: '',
  description: '',
  activity_date: '',
  venue: '',
  budget: '',
}

const roleName = {
  org_officer: 'Organization Officer',
  adviser: 'Adviser',
  student_affairs: 'Student Affairs',
  dean: 'Dean',
}

export default function App() {
  const [username, setUsername] = useState('')
  const [password, setPassword] = useState('')
  const [user, setUser] = useState(null)
  const [proposals, setProposals] = useState([])
  const [newProposal, setNewProposal] = useState(emptyProposal)
  const [error, setError] = useState('')
  const [success, setSuccess] = useState('')
  const [loading, setLoading] = useState(false)
  const [saving, setSaving] = useState(false)

  async function loadProposals() {
    const result = await api.get('proposals.php')
    setProposals(Array.isArray(result) ? result : [])
  }

  async function login(e) {
    e.preventDefault()
    setError('')
    setSuccess('')
    setLoading(true)

    try {
      const data = await api.post('auth.php', {
        username,
        password,
      })

      setToken(data.token)
      setUser(data.user)
      setPassword('')

      try {
        await loadProposals()
      } catch (e) {
        setError('Proposals could not load: ' + e.message)
      }
    } catch (e) {
      setError(e.message)
    } finally {
      setLoading(false)
    }
  }

  async function createProposal(e) {
    e.preventDefault()
    setError('')
    setSuccess('')
    setSaving(true)

    try {
      await api.post('proposals.php', {
        ...newProposal,
        budget: newProposal.budget || 0,
      })

      setNewProposal(emptyProposal)
      await loadProposals()
      setSuccess('Proposal saved successfully as draft!')
    } catch (e) {
      setError(e.message)
    } finally {
      setSaving(false)
    }
  }

  async function submitProposal(id) {
    if (!window.confirm('Submit this proposal for approval?')) return

    setError('')
    setSuccess('')

    try {
      await api.post(`proposals.php?action=submit&id=${id}`, {})
      await loadProposals()
      setSuccess('Proposal successfully submitted to Adviser!')
    } catch (e) {
      setError(e.message)
    }
  }

  async function decideProposal(id, decision) {
    const remarks = window.prompt('Enter your remarks:')
    if (remarks === null) return

    setError('')
    setSuccess('')

    try {
      await api.post(`proposals.php?action=decision&id=${id}`, {
        decision,
        remarks,
      })

      await loadProposals()

      setSuccess(
        decision === 'approved'
          ? 'Proposal approved successfully!'
          : 'Proposal returned successfully!'
      )
    } catch (e) {
      setError(e.message)
    }
  }

  function logout() {
    clearToken()
    setUser(null)
    setProposals([])
    setUsername('')
    setPassword('')
    setNewProposal(emptyProposal)
    setError('')
    setSuccess('')
  }

  function updateProposal(field, value) {
    setNewProposal((previous) => ({
      ...previous,
      [field]: value,
    }))
  }

  function statusClass(status) {
    return `status-badge status-${status || 'draft'}`
  }

  return (
    <main className="app">
      {isStaging && (
        <div className="staging-banner">
          STAGING: Development Version
        </div>
      )}

      <header className="app-header">
        <div className="brand">
          <div className="brand-icon">PL</div>
          <div>
            <h1>PanukalaLumina</h1>
            <p>Activity Proposal Approval System</p>
          </div>
        </div>

        {user && (
          <button className="button button-light" onClick={logout}>
            Logout
          </button>
        )}
      </header>

      <div className="page-container">
        {error && (
          <div className="alert alert-error">
            <span>⚠</span>
            <span>{error}</span>
          </div>
        )}

        {success && (
          <div className="alert alert-success">
            <span>✓</span>
            <span>{success}</span>
          </div>
        )}

        {user ? (
          <>
            <section className="welcome-card">
              <div>
                <p className="eyebrow">YOUR DASHBOARD</p>
                <h2>Welcome back, {user.full_name}!</h2>
                <p className="welcome-description">
                  Manage and monitor your activity proposals.
                </p>
              </div>

              <span className="role-badge">
                {roleName[user.role] || user.role}
              </span>
            </section>

            {user.role === 'org_officer' && (
              <section className="panel">
                <div className="section-heading">
                  <div>
                    <p className="eyebrow">GET STARTED</p>
                    <h2>Create New Proposal</h2>
                    <p>Fill in the details of your proposed activity.</p>
                  </div>
                  <span className="heading-icon">＋</span>
                </div>

                <form onSubmit={createProposal} className="proposal-form">
                  <div className="form-grid">
                    <div className="form-field full-width">
                      <label htmlFor="title">Activity Title</label>
                      <input
                        id="title"
                        value={newProposal.title}
                        onChange={(e) => updateProposal('title', e.target.value)}
                        placeholder="Enter activity title"
                        required
                      />
                    </div>

                    <div className="form-field full-width">
                      <label htmlFor="description">Description</label>
                      <textarea
                        id="description"
                        value={newProposal.description}
                        onChange={(e) => updateProposal('description', e.target.value)}
                        placeholder="Describe the proposed activity"
                        rows="4"
                        required
                      />
                    </div>

                    <div className="form-field">
                      <label htmlFor="activity-date">Activity Date</label>
                      <input
                        id="activity-date"
                        type="date"
                        value={newProposal.activity_date}
                        onChange={(e) => updateProposal('activity_date', e.target.value)}
                        required
                      />
                    </div>

                    <div className="form-field">
                      <label htmlFor="venue">Venue</label>
                      <input
                        id="venue"
                        value={newProposal.venue}
                        onChange={(e) => updateProposal('venue', e.target.value)}
                        placeholder="Enter venue"
                        required
                      />
                    </div>

                    <div className="form-field">
                      <label htmlFor="budget">Budget (₱)</label>
                      <input
                        id="budget"
                        type="number"
                        min="0"
                        step="0.01"
                        value={newProposal.budget}
                        onChange={(e) => updateProposal('budget', e.target.value)}
                        placeholder="Enter proposed budget"
                      />
                    </div>
                  </div>

                  <div className="form-actions">
                    <button
                      type="submit"
                      className="button button-primary"
                      disabled={saving}
                    >
                      {saving ? 'Saving...' : 'Save as Draft'}
                    </button>
                  </div>
                </form>
              </section>
            )}

            <section className="proposals-section">
              <div className="section-heading proposals-heading">
                <div>
                  <p className="eyebrow">ACTIVITY MANAGEMENT</p>
                  <h2>
                    {user.role === 'org_officer'
                      ? 'My Proposals'
                      : 'Pending Reviews'}
                  </h2>
                  <p>View proposal details and approval progress.</p>
                </div>

                <div className="proposal-count">
                  <strong>{proposals.length}</strong>
                  <span>Proposal(s)</span>
                </div>
              </div>

              {proposals.length === 0 ? (
                <div className="empty-state">
                  <div className="empty-icon">▤</div>
                  <h3>No proposals available</h3>
                  <p>There are currently no proposals for your account.</p>
                </div>
              ) : (
                <div className="proposal-list">
                  {proposals.map((p) => (
                    <article key={p.id} className="proposal-card">
                      <div className="proposal-card-top">
                        <div>
                          <p className="proposal-label">ACTIVITY PROPOSAL</p>
                          <h3>{p.title}</h3>
                        </div>

                        <span className={statusClass(p.status)}>
                          {p.status}
                        </span>
                      </div>

                      <div className="proposal-details">
                        <div className="detail-item">
                          <span className="detail-label">Date</span>
                          <strong>{p.activity_date}</strong>
                        </div>

                        <div className="detail-item">
                          <span className="detail-label">Venue</span>
                          <strong>{p.venue}</strong>
                        </div>

                        <div className="detail-item">
                          <span className="detail-label">Budget</span>
                          <strong>₱{p.budget}</strong>
                        </div>

                        <div className="detail-item">
                          <span className="detail-label">Current Approver</span>
                          <strong>{p.current_approver}</strong>
                        </div>
                      </div>

                      {user.role === 'org_officer' &&
                        ['draft', 'returned'].includes(p.status) && (
                          <div className="proposal-actions">
                            <button
                              onClick={() => submitProposal(p.id)}
                              className="button button-primary"
                            >
                              Submit for Approval
                            </button>
                          </div>
                        )}

                      {['adviser', 'student_affairs', 'dean'].includes(user.role) &&
                        p.status === 'pending' && (
                          <div className="proposal-actions">
                            <button
                              onClick={() => decideProposal(p.id, 'approved')}
                              className="button button-primary"
                            >
                              Approve
                            </button>

                            <button
                              onClick={() => decideProposal(p.id, 'returned')}
                              className="button button-danger"
                            >
                              Return
                            </button>
                          </div>
                        )}
                    </article>
                  ))}
                </div>
              )}
            </section>
          </>
        ) : (
          <div className="login-layout">
            <section className="login-intro">
              <p className="eyebrow">WELCOME TO</p>
              <h2>Panukala<span>Lumina</span></h2>
              <p>
                A simpler way to submit, review, and track student
                organization activity proposals.
              </p>
              <div className="intro-decoration">
                <span>Plan.</span>
                <span>Submit.</span>
                <span>Approve.</span>
              </div>
            </section>

            <div className="login-column">
              <section className="panel login-panel">
                <div className="login-heading">
                  <div className="login-icon">PL</div>
                  <h2>Welcome Back!</h2>
                  <p>Login to your PanukalaLumina account.</p>
                </div>

                <form onSubmit={login} className="login-form">
                  <div className="form-field">
                    <label htmlFor="username">Username</label>
                    <input
                      id="username"
                      value={username}
                      onChange={(e) => setUsername(e.target.value)}
                      placeholder="Enter your username"
                      autoComplete="username"
                      required
                    />
                  </div>

                  <div className="form-field">
                    <label htmlFor="password">Password</label>
                    <input
                      id="password"
                      type="password"
                      value={password}
                      onChange={(e) => setPassword(e.target.value)}
                      placeholder="Enter your password"
                      autoComplete="current-password"
                      required
                    />
                  </div>

                  <button
                    type="submit"
                    className="button button-primary login-button"
                    disabled={loading}
                  >
                    {loading ? 'Logging in...' : 'Login to Account'}
                  </button>
                </form>
              </section>

              <section className="panel sample-panel">
                <h3>Sample Accounts</h3>
                <p className="sample-description">
                  Use these accounts for testing.
                </p>

                {[
                  ['Org Officer', 'officer1', 'student123'],
                  ['Adviser', 'adviser1', 'student123'],
                  ['Student Affairs', 'affairs1', 'student123'],
                  ['Dean', 'dean1', 'admin123'],
                ].map(([role, account, pass]) => (
                  <div key={account} className="sample-account">
                    <div>
                      <strong>{role}</strong>
                      <span>{account}</span>
                    </div>
                    <span className="sample-password">{pass}</span>
                  </div>
                ))}
              </section>
            </div>
          </div>
        )}

        <footer className="app-footer">
          <strong>PanukalaLumina</strong>
          <span>© 2026 | Activity Proposal Approval System</span>
        </footer>
      </div>
    </main>
  )
}
