## My system: <PanukalaLumina: Activity Proposal Approval>

**Developer:** <Daisy lyn Samuel> (<BSIT-3A>)

### The problem in my own words
Student organizations at LCC experience delays when submitting activity proposals because the approval process is done through paper documents. Proposals need to pass through the adviser, student affairs office, and dean, which sometimes causes delays and late approvals. PanukalaLumina will make the process faster and easier by providing an online system where officers can submit proposals, approvers can review them, and users can track the approval status.

### Roles
| Role | What they can do |
| --- | --- |
| <Org Officer> | Create, view, update, delete, and resubmit proposals for their own organization. Track proposal status and read remarks. |
| <Adviser> | View proposals waiting for adviser approval, approve or return proposals, and provide remarks. |
| <Student Affairs> | View proposals waiting for student affairs approval, approve or return proposals, and provide remarks. |
| <Dean> | View proposals waiting for final approval, approve or return proposals, and provide remarks. |

### Resources (my database tables)
| Resource | Fields |
| --- | --- |
| <Organizations> | id, organization_name, description, status, created_at |
| <Proposals> | id, organization_id, officer_id, title, description, activity_date, venue, budget, status, current_approver, created_at, updated_at|
| <Approvals> | id, proposal_id, approver_id, approver_role, decision, remarks, approved_at |