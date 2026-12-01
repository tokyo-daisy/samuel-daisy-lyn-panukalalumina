# PanukalaLumina — Minimum Test Cases

Record the actual response/result after testing. Do not mark PASS unless you ran it.

| # | Role | Test | Expected result |
|---|---|---|---|
| 1 | Public | Login with valid officer account | Login success and token returned |
| 2 | Public | Login with wrong password | 401 / invalid credentials |
| 3 | Officer | View own proposals | Only own proposals are shown |
| 4 | Officer | Create proposal | Draft is created |
| 5 | Officer | Submit draft | Status becomes pending at adviser stage |
| 6 | Adviser | Approve proposal at adviser stage | Moves to Student Affairs stage |
| 7 | Student Affairs | Approve proposal at own stage | Moves to Dean stage |
| 8 | Dean | Approve proposal at dean stage | Final status becomes approved |
| 9 | Any approver | Return proposal with remarks | Status becomes returned for officer |
| 10 | Officer | Edit and resubmit returned proposal | Returns to adviser stage |
| 11 | Wrong role | Officer tries to make an approval decision | 403 / forbidden |
| 12 | Wrong stage | Dean tries to approve proposal waiting for adviser | 409 / stage rule failure |
| 13 | Approver | Submit decision without remarks | Validation error |
| 14 | Officer | Delete pending/approved proposal | Rejected by API |
| 15 | Public | Call protected endpoint without token | 401 / token required |

Important: current `approvals.php` only provides GET. The current project records approve/return decisions through `POST proposals.php?id=<id>&action=decision`. Confirm the expected CRUD interpretation for Approvals with your instructor before claiming full approval CRUD is complete.
