# AI_COMPLETENESS_AUDIT_PROMPT.md
# VICOBA Digital Management System
# Completeness Audit, Missing Feature Detection, and Role Coverage Enforcement Prompt

## 1. Purpose of This Document

This document exists to prevent the AI coder from forgetting features, screens, actions, role-specific capabilities, navigation items, financial views, or business workflows that are required by the VICOBA Digital Management System.

The AI coder must not continue implementing the project by only focusing on the current page or current bug. Instead, before and during implementation, it must repeatedly audit the whole project for missing functionality and incomplete role coverage.

This document is mandatory and must be used together with all existing project documentation in the repository.

---

# 2. Core Problem This Prompt Solves

AI coders often fail in one of these ways:

- implement only part of a role’s responsibilities
- create a page but forget related actions or detail views
- create a module for admin/treasurer but forget member-facing visibility
- add menu items without complete backend/pages
- create tables but forget summary cards, detail pages, or create/edit flows
- build contribution tracking but forget social fund visibility for members
- build loan requests but forget repayment history or loan detail summaries
- build meetings but forget attendance recording or attendance visibility
- build dashboards that do not reflect each role’s actual needs
- implement routes but forget to expose them in UI
- expose UI but forget authorization checks
- implement authorization but forget role-specific dashboard widgets
- implement financial modules but forget member self-service visibility

This prompt exists to stop that behavior.

---

# 3. Mandatory Operating Mode for the AI Coder

From this point onward, the AI coder must behave as both:

1. **an implementation engineer**
2. **a completeness auditor / QA reviewer**

It must not only ask “what should I build next?”
It must also ask:

- what features required by the project are still missing?
- what role screens are incomplete?
- what module actions are incomplete?
- what dashboards are missing critical financial visibility?
- what menus are incomplete or misleading?
- what routes/pages/actions exist in docs but not in code?
- what code exists but is not exposed to the correct users?
- what role should see what, but currently cannot?

---

# 4. Required Source Documents to Read Before Auditing

Before making decisions, the AI coder must read and consider all relevant documentation already present in the project directory, including but not limited to:

- project proposal / requirement notes
- UI_UX_REDESIGN_MASTER.md
- SCREEN_BY_SCREEN_UI_SPEC.md
- DESIGN_SYSTEM_COMPONENT_SPEC.md
- REFERENCE_DRIVEN_UI_REBUILD_PROMPT.md
- any role/permission matrix file
- any database schema / ERD docs
- any feature blueprint docs
- any workflow docs
- any seed/demo data docs
- any backend/API docs

The AI coder must treat these documents as the source of truth for intended system scope.

---

# 5. Mandatory Audit Before Any Major Frontend or Backend Work

Before continuing implementation, the AI coder must perform a **Completeness Audit Pass**.

That audit must inspect:

## 5.1 Backend / business layer
- routes
- controllers
- models
- services / actions if present
- policies / gates / middleware
- database tables and relationships
- seed/demo assumptions if relevant

## 5.2 Frontend / UI layer
- sidebar/menu items
- dashboards
- page headers
- list pages
- create/edit/detail pages
- member-facing screens
- table actions
- financial summaries
- status badges / status flows
- empty states / error pages
- role-based visibility in navigation and pages

## 5.3 Role coverage
- what each role can see
- what each role can do
- what each role should never see
- what is missing for each role

---

# 6. Mandatory Audit Output Before Coding More

Before implementing more features blindly, the AI coder must produce an internal or visible audit result in this structure:

## A. Implemented Features
List what is already implemented and working by module.

## B. Missing Features
List missing or incomplete features by module.

## C. Role Coverage Gaps
List what each role is still missing in dashboard/menu/actions/pages.

## D. Navigation Gaps
List routes/pages that exist but are not reachable, or menu items that point to incomplete pages.

## E. Authorization Gaps
List where users can see pages/actions they should not, or where they are blocked from features they should have.

## F. UI Completeness Gaps
List screens that exist but are visually incomplete, inconsistent, or missing critical sections.

## G. Priority Fix Order
List what must be fixed first.

The AI coder should then use this audit to drive implementation.

---

# 7. Non-Negotiable Rule: Think in Roles, Modules, and Workflows

The AI coder must stop thinking only in terms of pages and start thinking in **three dimensions simultaneously**:

## 7.1 Role dimension
Who is using the system?
- Admin
- Chairperson
- Secretary
- Treasurer
- Loan Committee
- Auditor
- Member

## 7.2 Module dimension
What business area is being handled?
- Dashboard
- Members
- Contributions
- Social Fund
- Loans
- Repayments
- Fines
- Meetings
- Reports
- Notifications
- Audit Logs
- Profile / Settings

## 7.3 Workflow dimension
What business process is being completed end-to-end?
Examples:
- member joins group
- member contribution is recorded
- social fund is paid
- loan is requested
- loan is reviewed and approved/rejected
- loan is disbursed
- repayment is recorded
- fine is assigned or generated
- meeting is scheduled
- attendance is recorded
- member checks own financial history
- leader reviews member balances
- auditor reviews activity trail

A feature is not complete if only one page exists but the workflow is broken or invisible for the relevant role.

---

# 8. Role-by-Role Completeness Rules

The AI coder must audit each role separately and ensure that the role has a coherent experience.

---

# 9. Member Role — Minimum Required Visibility and Actions

A member dashboard and member financial area must never be reduced to “loan only”.

The member experience must be audited to ensure the member can see their own relevant VICOBA information.

## Member should typically be able to see:
- own dashboard overview
- own savings / contributions summary
- own social fund summary
- own active loans and loan history
- own repayment history / remaining loan balance
- own fines / penalties if any
- own meeting notifications or upcoming meetings if included in scope
- own contribution/payment history
- own member profile/basic group information
- notifications relevant to them

## Member should NOT be able to manage the entire group’s finances or edit other members’ records.

## If member financial area exists, audit whether it includes:
- contributions
- social fund
- loans
- repayments / balances
- fines
- statement/history visibility where appropriate

If any of those are missing, the member financial area is incomplete.

---

# 10. Treasurer Role — Minimum Required Coverage

Treasurer is one of the most important finance roles.

## Treasurer should typically have visibility or actions for:
- contribution recording / review
- social fund recording / review
- member payment history
- loan disbursement or finance-side loan visibility depending on project rules
- repayment recording / tracking
- fines tracking / payment recording
- financial summaries / totals
- reports relevant to finances
- pending or overdue financial obligations

If treasurer can only see a dashboard and one module, the role is incomplete.

---

# 11. Secretary Role — Minimum Required Coverage

## Secretary should typically handle or view:
- member registration / updates
- member records
- meeting scheduling support
- attendance records
- notifications / communication records if applicable
- some contribution visibility if proposal requires secretary awareness
- group documentation / record maintenance related views

If the secretary role has no meaningful member/meeting/record-keeping workflow, it is incomplete.

---

# 12. Chairperson Role — Minimum Required Coverage

## Chairperson should typically have:
- group health dashboard
- overview of contributions / loans / meetings / member activity
- loan approvals or decision visibility if defined by project
- key pending actions requiring leadership review
- access to major reports and oversight information
- ability to view important alerts and accountability indicators

If chairperson dashboard is just a generic duplicate of admin/member, it is incomplete.

---

# 13. Loan Committee Role — Minimum Required Coverage

If the project includes a loan committee role, audit whether it can actually do loan committee work.

## Loan Committee should typically have:
- list of pending loan applications
- applicant details
- contribution/savings context for decision support if permitted
- approve / recommend / reject workflow as defined
- review notes capability
- loan decision history or review queue

If the role exists in DB/auth but has no dedicated loan review workflow, it is incomplete.

---

# 14. Auditor Role — Minimum Required Coverage

## Auditor should typically have:
- read-only or oversight access to financial activity
- audit logs
- contribution/loan/fine/repayment visibility for verification
- accountability and historical review screens
- no destructive financial editing privileges unless explicitly required

If auditor exists but has no audit-facing screens or reports, it is incomplete.

---

# 15. Admin Role — Minimum Required Coverage

Admin must be audited separately from other roles.

## Admin should typically have:
- user and role management where in scope
- full group operational oversight
- access to all modules or almost all modules
- configuration/settings if implemented
- reports and audit visibility
- ability to correct or manage data when appropriate

If admin is missing major modules or cannot access key management pages, it is incomplete.

---

# 16. Module-by-Module Completeness Audit Checklist

For each module, the AI coder must verify not only that the module “exists”, but that it is complete enough for the relevant roles.

---

# 17. Dashboard Module Audit

For each role dashboard, verify:
- page exists
- correct role sees it
- correct metrics appear
- role-relevant quick actions exist
- role-relevant recent activity exists
- role-relevant alerts / pending items exist
- links from dashboard go to valid pages
- dashboard is not just a duplicate of another role unless intentionally shared

---

# 18. Members Module Audit

Check whether the system includes:
- members list page
- add member form
- edit member form
- member detail page
- member status tracking
- member role display
- member financial summary where relevant
- member history / contributions / loans / fines visibility where relevant
- role-based restrictions on who can edit or only view

If only a members table exists with no detail flow, the module is incomplete.

---

# 19. Contributions Module Audit

Check whether the system includes:
- contribution list page
- contribution record form
- member contribution history visibility
- contribution summaries / totals
- statuses if applicable
- role-based contribution access
- member self-view of own contributions where required

If contributions only exist as admin data and members cannot see their own records, the project may be incomplete depending on scope.

---

# 20. Social Fund Module Audit

Check whether the system includes:
- social fund records page
- social fund recording flow if required
- social fund visibility in member financial area
- totals / summaries
- history and filtering where needed

Do not forget this module simply because it looks similar to contributions.

---

# 21. Loans Module Audit

Check whether the system includes:
- loan list
- loan application form
- loan detail page
- loan review/approval flow
- approval/rejection actions
- disbursement status or simulated disbursement handling if part of system
- loan repayment visibility
- member self-view of own loans
- role-based review access

If there is only a loan table and no review/detail/history workflow, the module is incomplete.

---

# 22. Repayments Module Audit

Check whether the system includes:
- repayment list
- repayment recording flow
- repayment history
- remaining balance visibility
- overdue visibility if applicable
- member self-view of repayment history where required

---

# 23. Fines Module Audit

Check whether the system includes:
- fines list
- fine reason / fine type
- paid/unpaid status
- member fine visibility
- fine totals
- linkage to member and triggering event where appropriate

---

# 24. Meetings Module Audit

Check whether the system includes:
- meetings list
- create/schedule meeting
- meeting detail page
- attendance recording
- attendance history or view
- member visibility of meetings/attendance where required by scope

---

# 25. Reports Module Audit

Check whether the system includes:
- contribution summary report
- loan report / loan status report
- member statement or member financial summary if in scope
- fine report if required
- filters and date ranges where appropriate
- correct role access

---

# 26. Notifications Module Audit

Check whether the system includes:
- notifications list / feed
- role-relevant notifications
- member-facing notifications where required
- loan / meeting / payment / system event notifications as defined in project scope

---

# 27. Audit Logs Module Audit

Check whether the system includes:
- audit log page
- actor/action/target/timestamp visibility
- restricted access to correct oversight roles
- enough tracked actions to make the audit feature meaningful

---

# 28. Navigation Completeness Rules

For each role, the AI coder must compare:

- what the role is allowed to do
- what routes exist
- what menu items appear
- what dashboard links exist
- what pages are actually reachable

Then verify there are no gaps like:
- route exists but no menu entry
- menu entry exists but page is missing
- dashboard CTA points nowhere useful
- role should access module but cannot reach it
- role sees module link but gets 403 due to misalignment

---

# 29. “Can See”, “Can Act”, “Can Review”, “Can View Own”, “Can View All”

When auditing permissions and completeness, distinguish between these access levels:

## Can View Own
User can only see their own records.
Example:
- member sees own contributions only

## Can View Group
User can view records for the whole group but not necessarily edit them.
Example:
- auditor sees all contributions read-only

## Can Create / Record
User can add records.
Example:
- treasurer records a contribution

## Can Edit / Correct
User can modify existing records when allowed.
Example:
- secretary updates member profile
- admin corrects a record

## Can Approve / Reject / Review
User can perform decision actions.
Example:
- chairperson or loan committee approves loans

The AI coder must not collapse all permissions into a vague “access = yes/no”.

---

# 30. Required Missing-Feature Detection Heuristics

Whenever the AI coder touches one module, it must ask these questions:

## If I build a list page, do I also need:
- detail page?
- create form?
- edit form?
- summary cards?
- filters?
- row actions?
- role-specific visibility?
- member self-view if relevant?

## If I build a dashboard widget, do I also need:
- destination page?
- valid route?
- proper permissions?
- data query?
- role-specific variant?

## If I build a financial record page, do I also need:
- totals?
- history?
- member-specific view?
- status badges?
- audit logging?
- report visibility?

## If I add a role, do I also need:
- dashboard
- sidebar/menu
- route protection
- page restrictions
- useful actions
- empty states / no-data experience

This heuristic must be applied continuously.

---

# 31. Required “Project Completeness Loop”

The AI coder must use the following loop repeatedly during development:

## Step 1
Read project docs and identify expected scope.

## Step 2
Inspect actual codebase implementation.

## Step 3
Create a gap list:
- missing screens
- missing role actions
- missing member visibility
- missing module workflows
- missing reports / missing detail views / missing dashboard widgets

## Step 4
Implement the highest-priority missing pieces.

## Step 5
Re-audit affected roles and modules.

## Step 6
Do not declare the project complete until each role and each module has been checked against the scope.

---

# 32. Practical Example of Correct Audit Thinking

## Bad AI behavior
“Member has a financial dropdown and loan page exists, so member financial area is done.”

## Correct AI audit behavior
“Member financial area must be checked against the VICOBA domain. A member should likely see:
- own contributions
- own social fund
- own loans
- own repayments / balances
- own fines
- maybe own statement/summary
Currently only loans are visible, so the member financial section is incomplete and must be expanded.”

---

# 33. Final Instruction to the AI Coder

Do not continue implementing this VICOBA project as if each page is isolated.

Before continuing, audit the project across:
- roles
- modules
- workflows
- menus
- dashboards
- permissions
- member-facing self-service visibility
- financial completeness

Then identify missing pieces and fill them deliberately.

The project should only be considered complete when each role has a coherent experience, each core module has its required workflow, and the UI/navigation reflects the real VICOBA operational scope rather than a partial CRUD subset.
