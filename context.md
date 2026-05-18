# context.md — Issue Reporting \& Resolution System

## 1\. Project Summary

Build a simple, maintainable Laravel web application that allows users to report system issues, track their progress, communicate with administrators, and close issues when resolved.

Administrators receive new issue notifications in their to-do list, review issue details, update status, request more information, apply changes outside or inside the system as needed, and mark issues as resolved.

The system should avoid over-engineering. Prefer Laravel conventions, simple CRUD flows, clear database design, clean UI/UX, and testable business rules.

\---

## 2\. Technology Stack

### Backend

* Laravel framework
* Laravel Boost for Laravel-aware AI development guidance
* MySQL database
* Laravel authentication
* Laravel notifications
* Laravel authorization policies
* Laravel queues optional for notifications; start with synchronous database notifications if simplicity is preferred

### Frontend

* Blade templates or Livewire if the project already uses it
* HTML5
* Tailwind CSS
* JavaScript only where needed for small interactions
* Responsive UI for desktop and mobile

### Development Guidance

* Use Laravel Boost to keep generated code aligned with the installed Laravel version and project conventions.
* Use Context7 when asking AI tools for package-specific or version-specific documentation.
* Do not blindly copy generated code. Confirm migrations, validation, authorization, and tests.

\---

## 3\. Main Goals

1. Allow users to register and log in.
2. Allow users to create issue reports.
3. Allow users to attach screenshots or files if needed.
4. Notify administrators when a new issue is submitted.
5. Show administrators a to-do list of open issues.
6. Allow administrators to review, comment, update priority, assign ownership, and change status.
7. Allow users to monitor issue progress.
8. Allow users to close an issue when everything is okay.
9. Keep the codebase easy to understand, test, and maintain.

\---

## 4\. Core User Roles

### 4.1 Normal User

A normal user can:

* Register and log in.
* Create a new issue.
* View only their own issues.
* Add comments to their own issues.
* See issue status history.
* Close their own issue after it is resolved or accepted.
* Reopen a closed issue only if the business rule allows it.

### 4.2 Administrator

An administrator can:

* View all issues.
* Receive new issues in their to-do list.
* Assign an issue to themselves or another administrator.
* Change issue status.
* Change issue priority.
* Comment on issues.
* Request more information from the user.
* Mark an issue as resolved.
* Close an issue if admin-side closure is allowed.
* View dashboard statistics.

### 4.3 Optional Super Admin

Only add this role if needed later. Avoid adding it at the beginning unless the project requires multiple admin levels.

A super admin can:

* Manage users.
* Promote users to administrators.
* Configure issue categories.
* View audit logs.

\---

## 5\. Issue Lifecycle

Use a simple status flow.

```text
Draft / Created
      ↓
Submitted
      ↓
Admin Reviewing
      ↓
In Progress
      ↓
Resolved
      ↓
Closed
```

### Status Definitions

|Status|Meaning|
|-|-|
|submitted|User submitted issue. Admin has not started review.|
|reviewing|Admin is checking the issue.|
|need\_info|Admin needs more information from user.|
|in\_progress|Admin or technical team is working on the issue.|
|resolved|Admin believes the issue has been fixed.|
|closed|User confirms everything is okay, or issue is finalized.|
|rejected|Issue is invalid, duplicate, not reproducible, or outside scope.|

### Recommended Status Rules

* New issue starts as `submitted`.
* Admin can move `submitted` to `reviewing`, `need\_info`, `in\_progress`, `resolved`, or `rejected`.
* User can add more information when status is `need\_info`.
* User can close issue only when status is `resolved`.
* Admin can reopen closed issue only if business requires it.
* Avoid allowing every role to change every status.

\---

## 6\. Main Features

### 6.1 Authentication

Use Laravel authentication scaffolding suitable for the project.

Requirements:

* Register
* Login
* Logout
* Password reset
* Forgot Password
* Email verification optional but recommended

### 6.2 User Issue Submission

Fields:

* Issue title
* System Name
* User Role
* Issue category
* Description
* System/module affected
* Priority selected by user: low, medium, high
* Optional screenshot/file attachment
* Optional expected result
* Optional actual result

Validation:

* Title required, max 150 characters.
* Description required, minimum 10 characters.
* Category required.
* Priority required.
* Attachment optional, limited file size and safe file types.

### 6.3 Admin To-Do List

The administrator dashboard should show:

* New submitted issues
* Issues assigned to current admin
* Issues needing action
* Overdue issues if due dates are used
* Count by status and priority

Keep this page simple:

* Filter by status
* Filter by priority
* Search title or issue number
* Sort by latest, priority, or oldest

### 6.4 Notifications

When user submits a new issue:

* Create database notification for administrators.
* Show unread notification count in admin layout.
* Link notification to issue detail page.

Optional later:

* Email notification
* Slack or WhatsApp integration
* Queue-based notification delivery

Start with database notifications for simplicity.

### 6.5 Issue Detail Page

For users:

* Issue title
* Status badge
* Priority badge
* Description
* Attachments
* Timeline
* Comments
* Close button if issue is resolved

For administrators:

* All user fields
* Change status
* Change priority
* Assign admin
* Internal notes if needed
* Comments
* Timeline

### 6.6 Comments

Comments allow user and admin communication.

Types:

* Public comments visible to user and admin.
* Internal notes visible only to administrators. Optional; add only if needed.

### 6.7 Status History / Timeline

Track important changes:

* Issue submitted
* Admin assigned
* Status changed
* Priority changed
* Comment added
* Issue resolved
* Issue closed

This is useful for accountability and support history.

### 6.8 File Attachments

Store files using Laravel Storage.

Recommended:

* Use private disk if attachments may contain sensitive data.
* Validate mime types.
* Do not expose direct public paths unless safe.
* Keep file table separate from issues for future flexibility.

\---

## 7\. Suggested Database Design

### 7.1 users

Use Laravel default users table and add simple role handling.

Recommended columns:

* id
* name
* email
* Phone
* password
* role: `user` or `admin`
* email\_verified\_at
* remember\_token
* timestamps

Avoid complex role/permission packages at the start unless the system needs many permissions.

### 7.2 issue\_categories

|Column|Type|Notes|
|-|-|-|
|id|bigint|Primary key|
|name|varchar|Example: Login, Payment, Report, Dashboard|
|slug|varchar|Unique|
|is\_active|boolean|Default true|
|timestamps|timestamps|Laravel default|

### 7.3 issues

|Column|Type|Notes|
|-|-|-|
|id|bigint|Primary key|
|issue\_no|varchar|Unique human-readable number, e.g. ISS-2026-0001|
|user\_id|foreignId|Reporter|
|category\_id|foreignId|Issue category|
|assigned\_admin\_id|foreignId nullable|Admin handling issue|
|system\_name|varchar(150)|Name of System issued|
|title|varchar(150)|Short issue title|
|description|text|Full issue details|
|affected\_module|varchar nullable|Module/system name|
|priority|enum/string|low, medium, high, critical|
|status|enum/string|submitted, reviewing, need\_info, in\_progress, resolved, closed, rejected|
|expected\_result|text nullable|Optional|
|actual\_result|text nullable|Optional|
|resolved\_at|timestamp nullable|Set when resolved|
|closed\_at|timestamp nullable|Set when closed|
|timestamps|timestamps|Laravel default|

Indexes:

* user\_id
* assigned\_admin\_id
* status
* priority
* category\_id
* created\_at
* issue\_no unique

### 7.4 issue\_comments

|Column|Type|Notes|
|-|-|-|
|id|bigint|Primary key|
|issue\_id|foreignId|Related issue|
|user\_id|foreignId|Comment author|
|body|text|Comment text|
|is\_internal|boolean|Default false|
|timestamps|timestamps|Laravel default|

Rules:

* Normal users cannot create internal comments.
* Normal users cannot view internal comments.
* Admins can view all comments.

### 7.5 issue\_attachments

|Column|Type|Notes|
|-|-|-|
|id|bigint|Primary key|
|issue\_id|foreignId|Related issue|
|uploaded\_by|foreignId|User who uploaded|
|original\_name|varchar|Original filename|
|file\_path|varchar|Storage path|
|mime\_type|varchar|File type|
|size|unsignedBigInteger|File size|
|timestamps|timestamps|Laravel default|

### 7.6 issue\_status\_histories

|Column|Type|Notes|
|-|-|-|
|id|bigint|Primary key|
|issue\_id|foreignId|Related issue|
|changed\_by|foreignId nullable|User/admin who changed it|
|old\_status|varchar nullable|Previous status|
|new\_status|varchar|New status|
|note|text nullable|Optional reason|
|timestamps|timestamps|Laravel default|

### 7.7 Optional: issue\_activity\_logs

Use this only if the system needs a broader audit trail.

|Column|Type|Notes|
|-|-|-|
|id|bigint|Primary key|
|issue\_id|foreignId|Related issue|
|user\_id|foreignId nullable|Actor|
|action|varchar|created, assigned, priority\_changed, etc.|
|old\_value|text nullable|Previous value|
|new\_value|text nullable|New value|
|timestamps|timestamps|Laravel default|

If `issue\_status\_histories` is enough, skip this table to keep the project simple.

\---

## 8\. Laravel Architecture

### 8.1 Recommended Folder Structure

```text
app/
  Enums/
    IssuePriority.php
    IssueStatus.php

  Http/
    Controllers/
      User/
        IssueController.php
      Admin/
        DashboardController.php
        IssueController.php

    Requests/
      StoreIssueRequest.php
      UpdateIssueStatusRequest.php
      StoreIssueCommentRequest.php

  Models/
    Issue.php
    IssueCategory.php
    IssueComment.php
    IssueAttachment.php
    IssueStatusHistory.php

  Notifications/
    NewIssueSubmittedNotification.php
    IssueStatusUpdatedNotification.php

  Policies/
    IssuePolicy.php

  Services/
    IssueService.php
    IssueNotificationService.php

resources/
  views/
    layouts/
      app.blade.php
      admin.blade.php

    issues/
      index.blade.php
      create.blade.php
      show.blade.php

    admin/
      dashboard.blade.php
      issues/
        index.blade.php
        show.blade.php

routes/
  web.php
```

### 8.2 Controllers

Keep controllers thin.

Controllers should:

* Receive request.
* Authorize action.
* Validate using Form Request.
* Call service when business logic is more than simple CRUD.
* Return view or redirect.

### 8.3 Services

Use services for business logic that will grow.

Recommended services:

* `IssueService`

  * create issue
  * update issue status
  * assign issue
  * close issue
  * create status history
* `IssueNotificationService`

  * notify admins
  * notify reporter

Do not create too many services too early.

### 8.4 Policies

Use `IssuePolicy`.

Policy methods:

* `viewAny(User $user)`
* `view(User $user, Issue $issue)`
* `create(User $user)`
* `update(User $user, Issue $issue)`
* `comment(User $user, Issue $issue)`
* `close(User $user, Issue $issue)`
* `changeStatus(User $user, Issue $issue)`

Simple rule:

* Admin can view and manage all issues.
* User can view and comment only their own issues.
* User can close only their own resolved issue.

### 8.5 Enums

Use PHP enums for statuses and priorities if the Laravel/PHP version supports them.

Example statuses:

* submitted
* reviewing
* need\_info
* in\_progress
* resolved
* closed
* rejected

Example priorities:

* low
* medium
* high
* critical

Enums make the code easier to maintain and reduce typo bugs.

\---

## 9\. Route Plan

### Public/Auth Routes

Use Laravel authentication routes.

### User Routes

```php
Route::middleware(\['auth'])->group(function () {
    Route::get('/issues', \[UserIssueController::class, 'index'])->name('issues.index');
    Route::get('/issues/create', \[UserIssueController::class, 'create'])->name('issues.create');
    Route::post('/issues', \[UserIssueController::class, 'store'])->name('issues.store');
    Route::get('/issues/{issue}', \[UserIssueController::class, 'show'])->name('issues.show');
    Route::post('/issues/{issue}/comments', \[IssueCommentController::class, 'store'])->name('issues.comments.store');
    Route::patch('/issues/{issue}/close', \[UserIssueController::class, 'close'])->name('issues.close');
});
```

### Admin Routes

```php
Route::middleware(\['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', \[AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/issues', \[AdminIssueController::class, 'index'])->name('issues.index');
        Route::get('/issues/{issue}', \[AdminIssueController::class, 'show'])->name('issues.show');
        Route::patch('/issues/{issue}/status', \[AdminIssueController::class, 'updateStatus'])->name('issues.status');
        Route::patch('/issues/{issue}/assign', \[AdminIssueController::class, 'assign'])->name('issues.assign');
        Route::post('/issues/{issue}/comments', \[AdminIssueCommentController::class, 'store'])->name('issues.comments.store');
    });
```

\---

## 10\. UI/UX Direction

### 10.1 Design Principles

* Simple and clean layout.
* Clear status and priority badges.
* Minimal clicks to submit an issue.
* Dashboard cards for quick understanding.
* Responsive layout for mobile users.
* Strong empty states.
* Clear success and error messages.

### 10.2 User Dashboard

Show:

* Total issues
* Open issues
* Resolved issues
* Closed issues
* Recent issues table

Issue table columns:

* Issue number
* Title
* Category
* Priority
* Status
* Last updated
* Action

### 10.3 Admin Dashboard

Show:

* New submitted issues
* Issues in progress
* Issues needing information
* High or critical priority issues
* Recent activity

Admin to-do list should prioritize:

1. Critical open issues
2. High priority submitted issues
3. Issues assigned to current admin
4. Issues waiting too long

### 10.4 Issue Form UX

Use:

* Short helper text below fields.
* Clear required labels.
* File upload hint.
* Preview selected file names.
* Submit button disabled during submission using simple JavaScript.
* Confirmation message after submit.

### 10.5 Status Badge Style

Suggested badge colors:

* submitted: blue
* reviewing: purple
* need\_info: orange
* in\_progress: yellow
* resolved: green
* closed: gray
* rejected: red

### 10.6 Priority Badge Style

Suggested badge colors:

* low: gray
* medium: blue
* high: orange
* critical: red

\---

## 11\. Business Rules

### Issue Creation

* Only authenticated users can create issues.
* Issue number must be generated automatically.
* New issue status is `submitted`.
* Admin notification is created after submission.

### Issue Visibility

* User can only see their own issues.
* Admin can see all issues.

### Issue Assignment

* Admin can assign issue to themselves or another admin.
* Assignment should create timeline/history entry.

### Status Change

* Only admin can change status except user close action.
* Every status change must create a history record.
* When status becomes `resolved`, set `resolved\_at`.
* When status becomes `closed`, set `closed\_at`.

### Close Issue

* User can close their issue only after it is marked `resolved`.
* Closing issue should ask for confirmation.
* Optional: allow user to add closing feedback.

### Comments

* Users can comment on their own issues unless closed.
* Admins can comment on any issue unless closed, or allow admin comments after closed if required.
* Internal comments are admin-only.

### Attachments

* Limit file size.
* Allow images and PDFs only at first.
* Scan or restrict dangerous file types.
* Store safely.

\---

## 12\. Validation Rules

### Store Issue

* title: required|string|max:150
* category\_id: required|exists:issue\_categories,id
* affected\_module: nullable|string|max:100
* priority: required|in:low,medium,high,critical
* description: required|string|min:10
* expected\_result: nullable|string
* actual\_result: nullable|string
* attachments.\*: nullable|file|max:5120|mimes:jpg,jpeg,png,pdf

### Store Comment

* body: required|string|min:2|max:5000
* is\_internal: boolean, admin only

### Update Status

* status: required valid issue status
* note: nullable|string|max:1000

\---

## 13\. Notification Plan

### New Issue Submitted

Recipient:

* All admins, or only admins responsible for the issue category if category ownership is added later.

Message:

* New issue submitted: `{issue\_no} - {title}`

Link:

* Admin issue detail page.

### Issue Status Updated

Recipient:

* Issue reporter.

Message:

* Your issue `{issue\_no}` status changed to `{status}`.

### Issue Comment Added

Recipient:

* Reporter if admin commented.
* Assigned admin if reporter commented.

\---

## 14\. Security Requirements

* Use Laravel authentication middleware.
* Use authorization policies for all issue actions.
* Never trust user-submitted `user\_id`.
* Validate all request data.
* Escape output in Blade templates.
* Protect file downloads using authorization.
* Do not allow users to access other users' attachments.
* Use CSRF protection.
* Avoid storing sensitive secrets in the database.
* Use `.env` for configuration.
* Keep admin middleware simple and tested.

\---

## 15\. Testing Plan

Use feature tests for main flows.

### Required Tests

* User can create issue.
* User cannot view another user's issue.
* Admin can view all issues.
* Admin receives notification after issue is submitted.
* Admin can update issue status.
* Status change creates history record.
* User can close resolved issue.
* User cannot close unresolved issue.
* User cannot create internal comment.
* Admin can create internal comment.
* File upload validation works.

### Optional Tests

* Dashboard counts are correct.
* Search and filters work.
* Notifications are marked as read.

\---

## 16\. Development Phases

### Phase 1 — Foundation

* Install Laravel.
* Configure MySQL.
* Set up authentication.
* Add admin role column.
* Create base layout with Tailwind CSS.
* Install and configure Laravel Boost for AI-assisted development.

### Phase 2 — Issue CRUD

* Create issue categories.
* Create issues table.
* Build user issue list, create, show pages.
* Generate issue number.
* Add validation and authorization.

### Phase 3 — Admin Workflow

* Build admin dashboard.
* Build admin issue list.
* Build admin issue detail page.
* Add assignment and status update.
* Add status history.

### Phase 4 — Notifications

* Add database notifications.
* Notify admins on new issue.
* Notify users on status update.
* Add notification dropdown or page.

### Phase 5 — Comments and Attachments

* Add public comments.
* Add optional internal notes.
* Add attachment upload.
* Add secure attachment download.

### Phase 6 — Polish and Testing

* Improve UI states.
* Add filters and search.
* Add feature tests.
* Refactor repeated code.
* Add seeders for admin and categories.

\---

## 17\. Suggested Seed Data

### Admin User

* name: System Administrator
* email: admin@example.com
* role: admin

### Categories

* Login Problem
* System Error
* Report Issue
* Data Correction
* Performance Problem
* Other

\---

## 18\. Maintainability Rules

1. Follow Laravel naming conventions.
2. Keep controllers small.
3. Use Form Requests for validation.
4. Use Policies for authorization.
5. Use Services only when logic becomes more than CRUD.
6. Use Enums for status and priority.
7. Use database indexes for filtered fields.
8. Do not add unnecessary packages at the start.
9. Prefer simple Blade and Tailwind before adding complex frontend frameworks.
10. Write feature tests for important workflows.
11. Keep admin and user routes separated.
12. Avoid duplicating issue status logic in many places.
13. Store status transition logic in one service or enum helper.
14. Keep UI consistent with shared Blade components.

\---

## 19\. Suggested Blade Components

```text
resources/views/components/
  app-layout.blade.php
  admin-layout.blade.php
  status-badge.blade.php
  priority-badge.blade.php
  alert.blade.php
  form-input.blade.php
  form-textarea.blade.php
  form-select.blade.php
  issue-card.blade.php
  timeline-item.blade.php
```

\---

## 20\. Suggested Model Relationships

### User

* hasMany issues
* hasMany assignedIssues
* hasMany issueComments

### Issue

* belongsTo user
* belongsTo category
* belongsTo assignedAdmin
* hasMany comments
* hasMany attachments
* hasMany statusHistories

### IssueCategory

* hasMany issues

### IssueComment

* belongsTo issue
* belongsTo user

### IssueAttachment

* belongsTo issue
* belongsTo uploadedBy

### IssueStatusHistory

* belongsTo issue
* belongsTo changedBy

\---

## 21\. Suggested Issue Number Format

Use:

```text
ISS-YYYY-000001
```

Example:

```text
ISS-2026-000001
```

Implementation idea:

* Generate inside `IssueService`.
* Use database transaction when creating issue.
* Keep unique index on `issue\_no`.

Avoid complicated distributed ID logic unless the system becomes high volume.

\---

## 22\. Example User Flow

1. User logs in.
2. User clicks "Report Issue".
3. User fills title, category, priority, description, and optional attachment.
4. User submits issue.
5. System creates issue number.
6. System saves issue with status `submitted`.
7. System notifies administrators.
8. Admin sees issue in to-do list.
9. Admin reviews issue and changes status to `in\_progress`.
10. User sees updated status.
11. Admin marks issue as `resolved`.
12. User checks system.
13. User clicks "Close Issue" if everything is okay.

\---

## 23\. Example Admin Flow

1. Admin logs in.
2. Admin opens dashboard.
3. Admin sees new issue in to-do list.
4. Admin opens issue detail page.
5. Admin assigns issue to self.
6. Admin changes status to `reviewing`.
7. Admin adds comment or requests more information.
8. Admin changes status to `in\_progress`.
9. Admin completes work and changes status to `resolved`.
10. User is notified.

\---

## 24\. Simple Acceptance Criteria

The first working version is complete when:

* A user can register and log in.
* A user can submit an issue.
* Admin can see submitted issue in dashboard/to-do list.
* Admin can change issue status.
* User can view issue progress.
* User can close issue after it is resolved.
* Notifications exist for new issue and status update.
* Authorization prevents users from seeing other users' issues.
* Important flows have feature tests.

\---

## 25\. AI Development Instructions for This Project

When using AI tools:

1. Always tell the AI the project uses Laravel, MySQL, Tailwind CSS, HTML5, and JavaScript.
2. Ask AI to follow Laravel conventions.
3. Ask AI to keep solutions simple and maintainable.
4. Use Laravel Boost so the AI can understand installed package versions and project context.
5. Use Context7 for current, version-specific documentation when generating code for Laravel packages or frontend libraries.
6. Ask for migrations, models, policies, form requests, controllers, routes, views, and tests in small steps.
7. Do not generate the whole application in one prompt.
8. Review every migration and authorization rule before running it.
9. Prefer feature-complete vertical slices:

   * migration
   * model
   * policy
   * controller
   * request
   * view
   * test
10. Keep the system simple until real requirements prove more complexity is needed.

\---

## 26\. First Implementation Checklist

* \[ ] Create Laravel project
* \[ ] Configure MySQL
* \[ ] Install authentication
* \[ ] Install Laravel Boost
* \[ ] Create admin middleware
* \[ ] Add role column to users table
* \[ ] Create issue categories migration/model/seeder
* \[ ] Create issues migration/model
* \[ ] Create issue comments migration/model
* \[ ] Create issue attachments migration/model
* \[ ] Create issue status histories migration/model
* \[ ] Create IssueStatus and IssuePriority enums
* \[ ] Create IssuePolicy
* \[ ] Create StoreIssueRequest
* \[ ] Create user issue pages
* \[ ] Create admin dashboard
* \[ ] Create admin issue management pages
* \[ ] Add database notifications
* \[ ] Add tests
* \[ ] Polish UI/UX

