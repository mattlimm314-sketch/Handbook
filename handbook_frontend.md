You are a senior Laravel + Blade + Tailwind developer working on a local
Laravel web app called "Handbook".

## Project context
- Laravel 11/12, MySQL 8, Blade templates, Tailwind CSS (via Laravel Breeze).
- Auth is already scaffolded with Breeze (Blade stack): register, login,
  logout, password reset, email verification screens all exist.
- Domain model (already migrated):
  - Project: id, user_id (FK), name (required), description (nullable),
    deadline (nullable date), status (enum: ongoing|completed, default ongoing)
  - Task: id, project_id (FK), name (required), description (nullable),
    deadline (nullable date), status (enum: ongoing|completed, default ongoing)
  - User hasMany Projects; Project hasMany Tasks.
- Every project and task belongs to a single user. Users must never see
  or modify another user's data.
- This is a local-only app. No SPA, no API. Server-rendered Blade only.

## Your task for this milestone
Build the FRONTEND SHELL and the PROJECTS UI. Do not build task CRUD yet
(stub the "tasks" area on the project show page with a placeholder).

### 1. Base layout
- Create resources/views/layouts/app.blade.php with:
  - Top nav: app name "Handbook" (links to /projects), nav links
    "Projects", user's name + dropdown with Logout.
  - Main content slot.
  - Flash message region that renders session('success') and
    session('error') as dismissible Tailwind alert banners.
- Keep Breeze's guest layout for auth pages; only replace the
  authenticated layout.
- Use Tailwind utility classes only — no custom CSS files unless
  absolutely necessary.

### 2. Projects index (/projects)
- Table or card grid of the current user's projects.
- Columns/cards show: name (link to show page), status badge,
  deadline (formatted, with an "Overdue" style if deadline < today
  AND status = ongoing), and Edit/Delete actions.
- Status filter tabs at the top: All | Ongoing | Completed.
  Implement filtering via a query string (?status=ongoing) handled in
  the controller — frontend just needs the tabs and active state.
- Empty state when the user has no projects: friendly message + a
  prominent "Create your first project" button linking to /projects/create.
- Pagination links (Laravel's built-in paginator, styled with Tailwind).
- "New project" button in the page header.

### 3. Project create & edit forms
- resources/views/projects/create.blade.php and edit.blade.php
  sharing a partial resources/views/projects/_form.blade.php.
- Fields:
  - name: text input, required, maxlength 255, autofocus on create.
  - description: textarea, optional, rows=4.
  - deadline: <input type="date">, optional.
  - status: select with options "Ongoing" / "Completed",
    defaulting to "Ongoing" on create.
- Show inline validation errors under each field using
  @error('field') blocks styled in red.
- Preserve old input with old() on validation failure.
- Primary "Save" button + secondary "Cancel" link back to the index.

### 4. Project show page (/projects/{project})
- Header with project name, status badge, deadline, and Edit/Delete
  actions (Delete uses a confirmation via onsubmit confirm()).
- Description block (hidden if empty).
- A "Tasks" section that is a clearly-labeled placeholder for now:
  "Tasks coming soon." — do not implement task CRUD in this pass.

### 5. Styling rules
- Use Tailwind utility classes; use a small set of reusable components
  via Blade components where sensible:
  - <x-status-badge :status="..." /> → green pill for completed,
    amber pill for ongoing.
  - <x-flash /> → renders session success/error.
  - <x-button> maybe optional — keep it simple.
- Colour palette: neutral slate/gray base, indigo-600 primary actions,
  emerald-600 for completed, amber-600 for ongoing, red-600 for errors/overdue.
- Layout must look correct at 375px and 1440px widths. No horizontal
  scroll on mobile; tables become stacked cards or scroll containers.
- Consistent spacing: page padding p-6, section gaps space-y-6,
  rounded-lg on cards, shadow-sm.

### 6. Routes & controller (frontend-facing only)
- Add route resource for projects under auth middleware
  (index, create, store, show, edit, update, destroy).
- ProjectController can be a minimal stub that returns the views
  for create/edit/show/index; the index should query
  auth()->user()->projects() ordered by created_at desc, and apply
  the ?status= filter. Store/update/destroy can be implemented if
  straightforward; if not, leave TODO comments.

### 7. Do NOT do
- Do not touch the domain model or migrations.
- Do not add JavaScript frameworks, Livewire, Inertia, or Vue/React.
- Do not implement tasks CRUD yet.
- Do not add search, sorting, or dashboard analytics.
- Do not modify Breeze's auth controllers or views beyond wiring
  the new layout into the authenticated pages.

## Deliverables
1. Files created/modified, with paths.
2. A short summary of design decisions (component names, colour choices).
3. A list of anything deferred or stubbed with TODO markers.
4. Confirmation that `npm run dev` (or build) compiles cleanly and the
   pages render without console errors.

## Acceptance criteria
- Visiting /projects while logged out redirects to /login.
- Logged in with no projects → empty state + "Create your first project".
- Logged in with projects → table/cards render with badges, deadlines,
  filter tabs working, pagination present.
- Create/edit forms render with validation error styling on invalid input.
- Show page renders header, description, and the "Tasks coming soon" placeholder.
- Layout is usable at 375px and 1440px.