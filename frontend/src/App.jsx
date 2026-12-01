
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

const colors = {
  green: '#176B50',
  dark: '#164B3A',
  light: '#EAF5EF',
  background: '#F5F8F6',
  text: '#24352D',
  muted: '#718078',
  border: '#E1E9E4',
}

const inputStyle = {
  width: '100%',
  boxSizing: 'border-box',
  padding: '12px',
  marginTop: '6px',
  marginBottom: '16px',
  border: `1px solid ${colors.border}`,
  borderRadius: '8px',
  font: 'inherit',
  background: '#FFFFFF',
}

const buttonStyle = {
  border: 'none',
  borderRadius: '8px',
  padding: '11px 18px',
  background: colors.green,
  color: '#FFFFFF',
  fontWeight: '600',
  cursor: 'pointer',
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

  function statusStyle(status) {
    const styles = {
      draft: { background: '#EDF0F2', color: '#56636B' },
      pending: { background: '#FFF3D9', color: '#95620A' },
      returned: { background: '#FCE8E8', color: '#B42318' },
      approved: { background: '#E1F5E9', color: '#167044' },
    }

    return {
      display: 'inline-block',
      padding: '5px 11px',
      borderRadius: '20px',
      fontSize: '12px',
      fontWeight: '700',
      textTransform: 'uppercase',
      ...styles[status],
    }
  }

  const cardStyle = {
    background: '#FFFFFF',
    border: `1px solid ${colors.border}`,
    borderRadius: '12px',
    padding: '22px',
    marginBottom: '16px',
  }

  const labelStyle = {
    display: 'block',
    fontWeight: '600',
    fontSize: '14px',
    color: colors.text,
  }

  const roleName = {
    org_officer: 'Organization Officer',
    adviser: 'Adviser',
    student_affairs: 'Student Affairs',
    dean: 'Dean',
  }

  return (
    <main style={{
      minHeight: '100vh',
      background: colors.background,
      color: colors.text,
      fontFamily: 'Arial, sans-serif',
    }}>

      {isStaging && (
        <div style={{
          background: '#FFF1C7',
          color: '#795500',
          textAlign: 'center',
          padding: '9px',
          fontSize: '13px',
          fontWeight: 'bold',
        }}>
          STAGING: Development Version
        </div>
      )}

      <header style={{
        background: colors.dark,
        color: '#FFFFFF',
        padding: '22px 6%',
        display: 'flex',
        justifyContent: 'space-between',
        alignItems: 'center',
        flexWrap: 'wrap',
        gap: '12px',
      }}>
        <div>
          <h1 style={{ margin: 0, fontSize: '25px' }}>
            PanukalaLumina
          </h1>
          <p style={{ margin: '5px 0 0', color: '#D5E9DE', fontSize: '13px' }}>
            Activity Proposal Approval System
          </p>
        </div>

        {user && (
          <button onClick={logout} style={{
            ...buttonStyle,
            background: '#FFFFFF',
            color: colors.dark,
          }}>
            Logout
          </button>
        )}
      </header>

      <div style={{
        maxWidth: '960px',
        margin: '35px auto',
        padding: '0 18px',
      }}>

        {error && (
          <div style={{
            ...cardStyle,
            color: '#B42318',
            background: '#FCE8E8',
            padding: '13px',
          }}>
            ⚠ {error}
          </div>
        )}

        {success && (
          <div style={{
            ...cardStyle,
            color: '#167044',
            background: '#E1F5E9',
            padding: '13px',
          }}>
            ✓ {success}
          </div>
        )}

        {user ? (
          <>
            <div style={cardStyle}>
              <p style={{ color: colors.muted, margin: '0 0 6px' }}>
                Welcome back!
              </p>

              <h2 style={{ margin: '0 0 8px' }}>
                {user.full_name}
              </h2>

              <span style={statusStyle('approved')}>
                {roleName[user.role] || user.role}
              </span>
            </div>

            {user.role === 'org_officer' && (
              <section style={cardStyle}>
                <h2 style={{ marginTop: 0 }}>Create New Proposal</h2>
                <p style={{ color: colors.muted, fontSize: '14px' }}>
                  Fill in the details of your proposed activity.
                </p>

                <form onSubmit={createProposal}>
                  <label style={labelStyle}>Activity Title</label>
                  <input
                    style={inputStyle}
                    value={newProposal.title}
                    onChange={(e) => setNewProposal({
                      ...newProposal,
                      title: e.target.value,
                    })}
                    placeholder="Enter activity title"
                    required
                  />

                  <label style={labelStyle}>Description</label>
                  <textarea
                    style={inputStyle}
                    value={newProposal.description}
                    onChange={(e) => setNewProposal({
                      ...newProposal,
                      description: e.target.value,
                    })}
                    placeholder="Describe the proposed activity"
                    rows="4"
                    required
                  />

                  <label style={labelStyle}>Activity Date</label>
                  <input
                    style={inputStyle}
                    type="date"
                    value={newProposal.activity_date}
                    onChange={(e) => setNewProposal({
                      ...newProposal,
                      activity_date: e.target.value,
                    })}
                    required
                  />

                  <label style={labelStyle}>Venue</label>
                  <input
                    style={inputStyle}
                    value={newProposal.venue}
                    onChange={(e) => setNewProposal({
                      ...newProposal,
                      venue: e.target.value,
                    })}
                    placeholder="Enter venue"
                    required
                  />

                  <label style={labelStyle}>Budget (₱)</label>
                  <input
                    style={inputStyle}
                    type="number"
                    min="0"
                    step="0.01"
                    value={newProposal.budget}
                    onChange={(e) => setNewProposal({
                      ...newProposal,
                      budget: e.target.value,
                    })}
                    placeholder="Enter proposed budget"
                  />

                  <button type="submit" disabled={saving} style={buttonStyle}>
                    {saving ? 'Saving...' : 'Save as Draft'}
                  </button>
                </form>
              </section>
            )}

            <section>
              <div style={{
                display: 'flex',
                justifyContent: 'space-between',
                alignItems: 'center',
                flexWrap: 'wrap',
                gap: '10px',
                marginBottom: '16px',
              }}>
                <div>
                  <h2 style={{ margin: 0 }}>
                    {user.role === 'org_officer'
                      ? 'My Proposals'
                      : 'Pending Reviews'}
                  </h2>
                  <p style={{ color: colors.muted, fontSize: '14px' }}>
                    Manage and monitor activity proposals.
                  </p>
                </div>

                <span style={{
                  background: colors.light,
                  color: colors.green,
                  padding: '8px 13px',
                  borderRadius: '20px',
                  fontWeight: 'bold',
                  fontSize: '13px',
                }}>
                  {proposals.length} Proposal(s)
                </span>
              </div>

              {proposals.length === 0 ? (
                <div style={{ ...cardStyle, textAlign: 'center' }}>
                  <h3>No proposals available</h3>
                  <p style={{ color: colors.muted }}>
                    There are currently no proposals for your account.
                  </p>
                </div>
              ) : (
                proposals.map((p) => (
                  <article key={p.id} style={cardStyle}>
                    <div style={{
                      display: 'flex',
                      justifyContent: 'space-between',
                      alignItems: 'center',
                      flexWrap: 'wrap',
                      gap: '10px',
                    }}>
                      <h3 style={{ margin: 0 }}>{p.title}</h3>
                      <span style={statusStyle(p.status)}>
                        {p.status}
                      </span>
                    </div>

                    <p style={{
                      color: colors.muted,
                      fontSize: '14px',
                      lineHeight: '1.7',
                    }}>
                      <strong>Date:</strong> {p.activity_date}<br />
                      <strong>Venue:</strong> {p.venue}<br />
                      <strong>Budget:</strong> ₱{p.budget}<br />
                      <strong>Current Approver:</strong> {p.current_approver}
                    </p>

                    {user.role === 'org_officer' &&
                      ['draft', 'returned'].includes(p.status) && (
                        <button
                          onClick={() => submitProposal(p.id)}
                          style={buttonStyle}
                        >
                          Submit for Approval
                        </button>
                      )}

                    {['adviser', 'student_affairs', 'dean'].includes(user.role) &&
                      p.status === 'pending' && (
                        <div style={{
                          display: 'flex',
                          gap: '10px',
                          flexWrap: 'wrap',
                        }}>
                          <button
                            onClick={() => decideProposal(p.id, 'approved')}
                            style={buttonStyle}
                          >
                            Approve
                          </button>

                          <button
                            onClick={() => decideProposal(p.id, 'returned')}
                            style={{
                              ...buttonStyle,
                              background: '#B42318',
                            }}
                          >
                            Return
                          </button>
                        </div>
                      )}
                  </article>
                ))
              )}
            </section>
          </>
        ) : (
          <div style={{
            maxWidth: '440px',
            margin: '45px auto',
          }}>
            <section style={cardStyle}>
              <div style={{ textAlign: 'center', marginBottom: '25px' }}>
                <h2 style={{ color: colors.dark, marginBottom: '8px' }}>
                  Welcome!
                </h2>
                <p style={{ color: colors.muted, fontSize: '14px' }}>
                  Login to your PanukalaLumina account.
                </p>
              </div>

              <form onSubmit={login}>
                <label style={labelStyle}>Username</label>
                <input
                  style={inputStyle}
                  value={username}
                  onChange={(e) => setUsername(e.target.value)}
                  placeholder="Enter your username"
                  required
                />

                <label style={labelStyle}>Password</label>
                <input
                  style={inputStyle}
                  type="password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  placeholder="Enter your password"
                  required
                />

                <button
                  type="submit"
                  disabled={loading}
                  style={{ ...buttonStyle, width: '100%' }}
                >
                  {loading ? 'Logging in...' : 'Login'}
                </button>
              </form>
            </section>

            <section style={cardStyle}>
              <h3 style={{ marginTop: 0 }}>Sample Accounts</h3>
              <p style={{ fontSize: '13px', color: colors.muted }}>
                Use these accounts for testing.
              </p>

              {[
                ['Org Officer', 'officer1', 'student123'],
                ['Adviser', 'adviser1', 'student123'],
                ['Student Affairs', 'affairs1', 'student123'],
                ['Dean', 'dean1', 'admin123'],
              ].map(([role, account, pass]) => (
                <div key={account} style={{
                  padding: '10px 0',
                  borderBottom: `1px solid ${colors.border}`,
                  fontSize: '13px',
                }}>
                  <strong>{role}</strong><br />
                  Username: {account}<br />
                  Password: {pass}
                </div>
              ))}
            </section>
          </div>
        )}

        <footer style={{
          textAlign: 'center',
          color: colors.muted,
          fontSize: '12px',
          padding: '25px 0',
        }}>
          PanukalaLumina © 2026 | Activity Proposal Approval System
        </footer>
      </div>
    </main>
  )
}
