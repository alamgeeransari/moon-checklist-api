# Production Release Checklist — Project Requirements

## Overview
- Purpose: A multi-organization platform to plan, assign, and complete production release checklists across roles (Developer, Team Lead, QA Tester, BA, UI/UX, PM, Release Manager, DBA, Infra/DevOps, etc.).
- Key idea: Managers create checklist requests selecting roles and employees; assignees fill answers (yes/no/n-a, text, checkbox) with remarks; status is tracked per role/employee and aggregated on dashboards.
- Tenancy: Global roles + org-specific roles. Super Admin can access all orgs; Project Admin manages projects and their resources.

## Architecture
- Frontend: React 18 + TanStack Router, TanStack Query, Tailwind CSS v4, TypeScript.
- Backend: Laravel (API v1), JWT auth (login/refresh/logout), rate limiting.
- Databases:
  - Primary: Identity and org data (users, orgs, roles, permissions).
  - Secondary: Checklist domain (checklists, questions, assignments, answers).
  - Testing: sqlite in-memory for both connections; foreign keys disabled in tests.
- APIs: Versioned under `/api/v1`, protected with `auth:api` (JWT bearer).

## Core Workflows
- Manager creates a checklist request: selects roles and employees (role → employees). System creates assignments for each selected employee/role.
- Assignee fills answers per question: answer types yes/no/n-a, free-text, checkbox, plus `remarks`.
- Completion tracking: Each assignment has its status; checklist shows overall progress with ✅ (done) / ❌ (pending) per assignee.
- Fallback delegation: If original assignee is on leave, Team Lead can fill on behalf; if the Team Lead is unavailable, a developer or a newly assigned user can fill. Project Manager can reassign/delegate assignments.
- Notifications: On employee creation, project assignment, and checklist request creation, send emails to relevant users.
- Dashboard: Table and chart (graph) views with filters for employee, role, checklist (old/new), project, date range.

## Entities
Note: Suggested normalized design stores answers in a separate `checklist_answers` table rather than embedding in questions. Fields below include both your list and normalized recommendations.

- Super Admin
  - id, email, password, etc

- Organization
  - id, code, name, logo, desc, address, phone, email, password, etc

- Project
  - id, code, name, desc, etc

- Task (Project Task)
  - id, code, title, desc, start_date, end_date, status, etc

- Users
  - id, code, name, email, phone, address, etc

- Roles
  - id, name, status, etc
  - Scope: global or organization-specific

- Permission
  - id, name, etc

- Checklist
  - id, version, date, desc, release_type Enum(Major, Minor, Patch, Hotfix, Security),
  - bug_type Enum(Critical, High Priority, Known Limitation), remarks
  - task_id (relation), project_id (relation)

- Checklist Questions
  - id, code, question,
  - type Enum(yes_no_na | text | checkbox) [UI: radio/text input/checkbox]
  - exception (boolean), remarks (string), order (float)
  - role_id (question is role-scoped)
  - Recommended: do NOT store `answer` here; use `checklist_answers`

- Checklist Assignments (Delegation + Assignment)
  - id, checklist_id, talent_id (employee/user), role_id,
  - delegated_by (user id; optional), timestamps, soft deletes

- Checklist Answers (Recommended)
  - id, assignment_id, question_id,
  - answer_value: (yes/no/n-a as enum) OR text OR checkbox[] (JSON)
  - remarks (string), answered_by (user id), answered_at (datetime)

- Settings
  - id, org_code, etc

- Dashboard
  - Aggregated views: completion rates, pending items, per-role/employee breakdowns

## Pivot Table Relations
- Organization hasMany Projects
- Organization hasMany Roles
- Organization hasMany Users
- Role hasMany Permissions
- Project belongsTo Organization
- Project hasMany Tasks
- Task belongsTo Project
- User hasMany Projects
- Project belongsToMany Users (if using many-to-many for membership)
- User hasOne Role (or belongsToMany Roles if multi-role)
- Role hasMany Users (or belongsToMany Users)
- User hasMany Tasks
- Task hasMany Users (assignments)
- Task hasMany Checklists
- Checklist belongsTo Task
- Role hasMany Checklist Questions
- Checklist hasMany Checklist Assignments
- ChecklistQuestion hasMany Checklist Answers
- ChecklistAssignment hasMany Checklist Answers

## Permissions & Roles
- Super Admin: Full platform access across orgs; can create orgs, projects, users, roles, questions, checklists.
- Project Admin: Create projects; manage roles, permissions; manage users (create, transfer, soft delete, edit); bulk import via Excel.
- Manager: Create checklist requests; select roles and employees; reassign/delegate; review status.
- Assignees (role-based): Fill answers for assigned checklists.

## Notifications
- Employee created → email to employee with onboarding details.
- Project assignment → email to assigned users.
- Checklist request created → emails to selected employees with link to fill.

## Filters & Dashboard
- Filters: employee, role, checklist (old/new), project, date range, status.
- Dashboard: Table + chart (bar/pie) with drill-down; export CSV.

## API Outline (v1)
- Auth: POST /auth/login, POST /auth/refresh, POST /auth/logout, GET /auth/me
- Roles: CRUD (global + org-level), assign to users
- Projects/Tasks: CRUD and membership endpoints
- Checklists: CRUD + restore + force delete
- Checklist Questions: CRUD + restore + force delete
- Checklist Assignments: CRUD + restore + force delete; delegation fields
- Checklist Answers: CRUD and list per assignment/question; aggregate endpoints
- Dashboard: summary endpoints for completion metrics

## Frontend Features
- Auth flow with JWT; token refresh; role-based route guards.
- Assignments view: status per assignee; ✅/❌; filters.
- Filling answers UX: radio (yes/no/n-a), text input, checkbox(es), remarks; save and submit.
- Manager creation UX: select roles + employees; bulk add; schedule; email preview.
- Admin tools: role/permission management; user management; bulk import/export.

## Data & Validation
- Use Form Requests for all create/update endpoints.
- Enforce enums and type checks; `order` is float; `remarks` optional.
- Soft deletes across domain models; provide restore and force delete endpoints.

## Testing
- Feature tests for auth, checklists, questions, assignments, answers.
- sqlite in-memory for tests; create minimal FK stubs; disable FKs in migrations when testing.

## Postman Collection
- Main collection: "Moon Checklist APIs" with subfolders: Auth, Checklist, Checklist Questions, Checklist Assignments, Checklist Answers.
- Variables: baseUrl, version (v1), token; includes sample requests.

## Security & Quality
- Rate limiter for APIs; throttle per user/IP.
- Pagination and server-side filtering on list endpoints.
- Audit logs: who answered/edited/deleted; timestamps.
- Access control: middleware/policies by role/permission.

## Enhancements & Future Plans
- Multi-role support per user; org-level role templates.
- Webhooks for CI/CD integrations (e.g., trigger checklist on release tag).
- SSO (OIDC/SAML) for enterprise orgs.
- Attachments: allow evidence files on answers (screenshots, logs).
- Reminders: scheduled emails/slack notifications for pending assignments.
- SLA/Deadlines: per checklist/assignment; escalations.
- Mobile-friendly UI; offline drafts.
- Accessibility (WCAG), i18n (Hindi/English), dark mode.
- Bulk operations: import/export of questions/assignments.
- Advanced dashboards: trend analysis, role-based KPIs.

## Setup Summary
- Primary DB: users/orgs/roles; Secondary DB: checklist domain (moon_checklist_apis).
- Environment keys: `DB_*` (primary), `DB2_*` (secondary), `JWT_SECRET`.
- Run migrations per connection; use tests with sqlite.

