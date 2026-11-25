# PanukalaLumina – Activity Proposal Approval System

**Developer:** Daisy Lyn Samuel (BSIT-3A)

## The problem in my own words
Student organizations at LCC submit activity proposals using paper documents. Since proposals must pass through several offices, papers can be delayed and officers may not know whose approval is pending. PanukalaLumina provides an online process for submitting proposals, reviewing them in order, and tracking their status and remarks.

## Roles
| Role | What they can do |
|---|---|
| Org Officer | Manage proposals for their own organization, view status and remarks, and resubmit returned proposals. |
| Adviser | View proposals awaiting adviser review and approve or return them with remarks. |
| Student Affairs | Review proposals at the student-affairs stage and approve or return them with remarks. |
| Dean | Review proposals at the final stage and approve or return them with remarks. |

## Resources
| Resource | Fields |
|---|---|
| Users | id, full_name, username, password_hash, role, organization_id, created_at |
| Organizations | id, organization_name, description, status, created_at |
| Proposals | id, organization_id, officer_id, title, description, activity_date, venue, budget, status, current_approver, created_at, updated_at |
| Approvals | id, proposal_id, approver_id, approver_role, decision, remarks, approved_at |

## Key feature
A proposal must move from adviser to student affairs to dean in that exact order. If any approver returns it, it goes back to the officer for revision. PHP checks the logged-in role and current stage before changing status so users cannot bypass approvals by editing frontend requests.

## Rules
1. Only logged-in users can access protected endpoints.
2. An Org Officer can create, edit, delete, and resubmit proposals only for the organization assigned to their account.
3. An Adviser can act only on proposals whose current approver is `adviser`; Student Affairs can act only at `student_affairs`; the Dean can act only at `dean`.
4. Approvals must follow adviser → student affairs → dean. A stage cannot be skipped or repeated after it has advanced.
5. Every approve or return decision must include a remark.
6. A returned proposal goes to `returned` and can only be revised/resubmitted by its owning Org Officer.
7. Only a Dean's approval makes a proposal `approved`; approval by earlier roles only advances it to the next stage.
8. Only the owning Org Officer can delete a proposal, and only while it is `draft` or `returned`.
9. Organization and proposal records must reference existing records; budget must be zero or greater and activity date must be valid.

## Backend setup
1. Import `database.sql` in phpMyAdmin (database name: `panukalalumina`).
2. Copy `api/config.local.example.php` to `api/config.local.php` and set your MySQL credentials.
3. Start Apache and MySQL in XAMPP. Open `http://localhost/it304-3a-samuel-daisy-lyn-dev/api/health.php`.
4. Import `postman/PanukalaLumina.postman_collection.json` into Postman and set `base_url` to your local API URL.

Demo accounts (change these passwords before any real deployment):
- `officer1` / `student123`
- `adviser1` / `student123`
- `affairs1` / `student123`
- `dean1` / `admin123`
