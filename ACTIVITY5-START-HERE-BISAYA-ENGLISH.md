# PanukalaLumina — Activity #5 Start Here
## Simple Bisaya-English guide based on Sir's announcement

This pack keeps the project files you uploaded and adds a practical checklist. It is **not a claim that Activity #5 is already finished**. You still need to run, test, understand, and complete the required features.

## A. What Sir is asking you to deliver

Follow the video playlist in order:

1. **From API to Page** — React must display data coming from your PHP API.
2. **Add, Edit, Delete** — implement the required CRUD pages.
3. **Login, Roles, Logout** — each role must log in, see allowed pages/actions, and log out.
4. **Key Feature and Errors** — implement the approval sequence and show useful validation/error messages.
5. **Build, Staging, Pull Request** — build the React app, commit/push to `dev`, test staging, then open a PR from `dev` to `main`.

Your own project is **PanukalaLumina**, not LockerLumina. Use the teacher's videos as a process guide, but use PanukalaLumina's roles and rules in `README.md` and `PROJECT.md`.

## B. Important: what is currently in this uploaded project

- `database.sql` — database schema and demo records are present.
- `api/` — PHP API files are present.
- `frontend/` — React + Vite project is present.
- `frontend/src/App.jsx` — still the IT304 Notes sample page, not yet the PanukalaLumina interface.
- `frontend/src/api.js` — currently does not attach a Bearer token to protected API requests.
- `api/approvals.php` — currently supports GET only; it says decisions are written through `proposals.php?action=decision`. This does not yet satisfy the full Approvals CRUD requirement written in `PROJECT.md`.
- `api/config.local.php` — database name has been aligned to `panukalalumina` to match `README.md` and the SQL setup. If you created a differently named database, update this value to exactly match your phpMyAdmin database name.

So, this is a starter/project pack. **Do not submit it as finished until you complete the checklist and verify each feature.**

## C. Folder setup on Windows + XAMPP

1. Extract this ZIP into `C:\xampp\htdocs\`.
2. Open the extracted folder `it304-3a-samuel-daisy-lyn-dev` in VS Code.
3. Start **Apache** and **MySQL** in XAMPP.
4. Open phpMyAdmin: `http://localhost/phpmyadmin`.
5. Create/import the database using `database.sql`. The expected database name in the README/config is `panukalalumina`.
6. Check `api/config.local.php`: host `127.0.0.1`, database `panukalalumina`, username `root`, password blank for a default local XAMPP setup. Change credentials if yours are different.
7. Test the API in browser: `http://localhost/it304-3a-samuel-daisy-lyn-dev/api/health.php`.

If your extracted folder has a different name, replace `it304-3a-samuel-daisy-lyn-dev` in the URL with your actual folder name.

## D. Run the React frontend

Open a VS Code terminal in the project root, then:

```powershell
cd frontend
npm install
npm run dev
```

Open `http://localhost:5173`.

- `npm run dev` = local development while coding. Keep the terminal open.
- `npm run build` = creates/updates `frontend/dist/`. Run this after finishing frontend changes and before pushing.
- If `cd frontend` says the folder cannot be found, you are not in the extracted project root. Run `pwd` and `dir`; the correct root must show `api`, `frontend`, `database.sql`, and `README.md`.

## E. Required work — do this in priority order

### Priority 1 — Make API + database reliable
- Confirm `api/health.php` returns JSON with `ok: true`.
- Test login for all four demo roles.
- Check API responses and PHP errors before building the UI.
- Confirm database name in phpMyAdmin matches `api/config.local.php`.

### Priority 2 — Build login and role handling
Roles from your README:
- Org Officer
- Adviser
- Student Affairs
- Dean

Requirements:
- Login form sends username/password to `POST /api/auth.php`.
- Save the returned token only after successful login.
- Every protected API call must send `Authorization: Bearer <token>`.
- Provide a logout button that clears the saved token and user data.
- Show the correct navigation/actions based on the user's role.
- Do not rely on hiding buttons only: PHP must enforce role permissions too.

Demo accounts from your `database.sql`:
| Role | Username | Password |
|---|---|---|
| Org Officer | `officer1` | `student123` |
| Adviser | `adviser1` | `student123` |
| Student Affairs | `affairs1` | `student123` |
| Dean | `dean1` | `admin123` |

These are sample accounts, not personal passwords. Verify each login works against your imported database before putting them on the login page.

### Priority 3 — CRUD pages
The requirements in your `PROJECT.md` list these main resources:
- Organizations: Create, Read, Update, Delete.
- Proposals: Create, Read, Update, Delete.
- Approvals: Create, Read, Update, Delete (confirm with Sir how he expects approval history edits/deletes to work; the current API only reads approval history and records decisions through the proposal decision action).

Each page must use your PHP API, not just hard-coded sample rows.

### Priority 4 — Key approval workflow
The required order is:

`Org Officer submits → Adviser → Student Affairs → Dean → Approved`

Rules:
- A return at any stage sends the proposal back to the officer as `returned`.
- Officer can revise and resubmit their own returned proposal.
- Each approver only acts when the proposal is waiting at their stage.
- Only Dean approval makes the final status `approved`.
- Every approve/return action must include remarks.
- PHP must enforce these rules, even if someone manually sends a request from Postman.

### Priority 5 — Search, filters, responsive layout, and errors
- Add search/filter to the main list.
- Add pagination once records exceed 20.
- Make the layout usable on phone and laptop.
- Display understandable messages for failed login, missing fields, invalid data, wrong role, wrong approval stage, and network/database errors.

## F. Build and Git flow required by Sir

Run these from the **repository root** (not from inside `frontend`):

```powershell
cd frontend
npm run build
cd ..
git status
git add .
git commit -m "Complete Activity 5 React frontend"
git push origin dev
```

If you have not switched to `dev` yet, do that first from the repo root:

```powershell
git switch dev
```

Only use the commit message above if it accurately describes the changes you made. Commit in smaller meaningful parts if possible.

Then:
1. Open your staging site for the `dev` branch.
2. Test login for every role.
3. Test each CRUD operation.
4. Test the full approval chain and return/resubmit path.
5. Fix issues, rebuild, commit, and push again.
6. When everything passes, open a Pull Request from `dev` to `main`.
7. Put all demo usernames/passwords in the PR description, as Sir instructed.
8. Deadline in the announcement you sent: **Monday, December 7, 2026, 11:59 PM**.

## G. Before asking for a defense/demo, be ready to explain

- What each React page/component does.
- How `api.js` sends requests to PHP.
- How the Bearer token is attached and cleared on logout.
- How PHP checks the role and proposal stage.
- How the database foreign keys connect users, organizations, proposals, and approvals.
- Why `npm run dev` is different from `npm run build`.
- What each important error response means.

Use the checklist in `ACTIVITY5-CHECKLIST.md` and record your own test results.
