# Activity #5 Completion Checklist — PanukalaLumina

Mark an item only after you personally run and verify it.

## Setup
- [ ] Extracted the project into `C:\xampp\htdocs\`
- [ ] Opened the correct project root in VS Code
- [ ] Apache and MySQL are running
- [ ] Imported `database.sql` into database `panukalalumina`
- [ ] `api/config.local.php` matches the actual local DB credentials
- [ ] `api/health.php` returns `ok: true`
- [ ] `npm install` completes inside `frontend/`
- [ ] `npm run dev` opens the React app at `http://localhost:5173`

## React frontend
- [ ] Replaced the Notes sample with PanukalaLumina pages
- [ ] Login page connects to `auth.php`
- [ ] Token is sent with protected API requests
- [ ] Logout clears the saved token
- [ ] Role-based navigation/actions work
- [ ] Organization CRUD uses the API
- [ ] Proposal CRUD uses the API
- [ ] Approval history/decision UI uses the API
- [ ] Search/filter works
- [ ] Pagination appears when there are more than 20 records
- [ ] Phone and laptop layout checked
- [ ] Error and success messages are understandable

## Workflow and security
- [ ] PHP enforces permissions; frontend hiding is not the only protection
- [ ] Officer can only manage their own organization's proposals
- [ ] Approval stage order cannot be skipped
- [ ] Every decision requires remarks
- [ ] Return sends proposal back to officer
- [ ] Only Dean approval makes proposal approved
- [ ] Prepared statements are used
- [ ] No real passwords/secrets committed

## Role login tests
- [ ] `officer1` / `student123`
- [ ] `adviser1` / `student123`
- [ ] `affairs1` / `student123`
- [ ] `dean1` / `admin123`

## Build, staging, PR
- [ ] Ran `npm run build` inside `frontend/`
- [ ] Checked `frontend/dist/` was updated
- [ ] Committed and pushed changes to `dev`
- [ ] Tested the staging site (not only localhost)
- [ ] Added demo accounts to PR description
- [ ] Opened PR from `dev` to `main`
- [ ] Can explain the code during defense
