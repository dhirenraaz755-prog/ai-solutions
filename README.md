 # AI-Solutions

PHP + MySQL site for an AI consulting company. There's a public-facing marketing site (home, services, projects, gallery, events, blog, contact) and a separate admin panel for managing all of that content plus inquiries and users.

Built with plain PHP (mysqli, no framework) and vanilla JS/CSS. Runs fine on XAMPP or any standard Apache/MySQL setup.

## Getting it running

1. Drop the folder into your server's web root (e.g. `htdocs/` on XAMPP).
2. Create a MySQL database called `ai_solutions`.
3. Import the schema/SQL if you have one — you'll need these tables: `inquiries`, `demo_requests`, `feedback`, `gallery`, `events`, `articles`, `projects`, `services`, `admin_users`, `admin_activity_log`.
4. Open `includes/db.php` and set your DB credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'ai_solutions');
   ```
5. Make sure `uploads/` and its subfolders (`articles`, `events`, `gallery`, `hero`, `projects`) are writable — image uploads go there.
6. Start Apache + MySQL and load the site. Admin login is at `admin/login.php`.
 

## Public pages

**`index.php`** — homepage, hero banner, services/projects teaser, and a quick feedback form right on the page that drops new reviews into the `feedback` table (they start hidden until an admin approves them).

**`services.php`** — lists whatever services are currently active in the `services` table.

**`projects.php`** — portfolio/case studies pulled from `projects`. Has a little helper, `extractTechs()`, that scans each project's description against a list of known tech keywords so it can auto-tag projects with the right tech badges. On the frontend there's filtering by industry and a grid/list view toggle.

**`gallery.php`** — image gallery with category filters, a search box, and a lightbox for viewing images full-size. Most of the interactivity here is JS-driven (opening/closing the lightbox, navigating slides, filtering by category, live search, switching column layouts).

**`events.php`** — splits events into Upcoming and Past tabs. Clicking an event opens a modal with the full details, and there's a share button on each one.

**`blog.php`** — published articles from the `articles` table.

**`contact.php`** — two forms here: a general inquiry form (goes into `inquiries`) and a "Request a Demo" form (goes into `demo_requests`). Both default to pending status so admin can review them.

**`feedback.php`** — public reviews page. Visitors can see existing testimonials and leave their own, complete with a hover-to-preview star rating widget.

## Admin panel

Everything under `admin/` is gated by `admin/includes/auth.php`, which checks for an active session and bounces you to the login page if you're not signed in.

**Login (`admin/login.php`)** isn't just a basic form check — it actually locks an account after 5 failed attempts in a row (tracked via `failed_attempts` / `locked_until` on the user record), and every login, failed login, and lockout gets written to `admin_activity_log` with the IP and user agent.

### Security features already in place

A few things worth calling out specifically since they're easy to miss just skimming the file list:

- **reCAPTCHA v3** on the login form. It's the invisible, score-based version (`grecaptcha.execute(...)` with `action: 'admin_login'`), not the old checkbox style — a token gets generated client-side on page load and is verified server-side against Google's `siteverify` endpoint (via `cURL`, falling back to `file_get_contents` if cURL isn't available) before the login attempt is even processed.
- **Password hashing with bcrypt** — `password_hash($pass, PASSWORD_BCRYPT)` is used everywhere a password gets stored (new admin creation, self password change, admin-initiated password reset), and `password_verify()` is used to check logins. Plaintext passwords are never stored or compared directly.
- **Account lockout** — after 5 failed login attempts in a row, the account locks for a set period (`locked_until` on `admin_users`), and the counter resets on the next successful login. An admin can manually clear someone's lockout from `admin/users.php`.
- **Session timeout** — admin sessions auto-expire after **10 minutes of inactivity**. `admin/includes/auth.php` checks `last_activity` against the current time on every protected page load; if it's been too long, the session gets destroyed, a `timeout` event is logged to `admin_activity_log`, and the user is sent back to the login screen. There's also a manual "lock session" button in `admin/logs.php` if you want to lock things early yourself.

### A few other things worth knowing about

- **Output escaping** — most places that print user-submitted or DB-stored text back onto a page run it through `htmlspecialchars()` first, so basic stored-XSS via inquiry names, review text, etc. is mostly covered.
- **Role field on admin accounts** — `admin_users` has a `role` column (defaults to `'admin'`), settable when creating a new admin from `admin/users.php`. Right now it's just stored and displayed as a badge — there's no actual permission logic anywhere that treats one role differently from another yet, so it's more of a label than real role-based access control at the moment.
- **Pagination** — `admin/inquiries.php` paginates results properly (page number clamped to a valid range, `LIMIT`/`OFFSET` query). Worth carrying that same pattern over to `demo_requests.php`, `feedback.php`, etc. if those lists grow large, since right now they just load everything at once.
- **Image uploads** — gallery, events, articles, and projects all handle file uploads with `move_uploaded_file()`, but none of them check the actual file type (no `getimagesize()`, no MIME check, no extension whitelist) before saving it into `uploads/`. Combined with the note below about the `.htaccess` files in those folders, this is worth tightening up.
- **No CSRF protection** — none of the admin forms include a CSRF token, so all the add/edit/delete/toggle actions are vulnerable to cross-site request forgery if an admin is tricked into visiting a malicious page while logged in. Worth adding token checks on top of the session auth that's already there.
- **IP + user agent logging** — every entry in `admin_activity_log` captures the IP address (and login attempts capture the user agent too), so the audit trail has enough detail to actually investigate suspicious activity, not just a list of "something happened."

**Dashboard (`admin/dashboard.php`)** is mostly a pile of `COUNT()` queries — total inquiries, feedback count, upcoming events, gallery items, published articles, average rating, inquiries in the last week, total projects — plus a recent-inquiries list, top 5 countries by inquiry volume, a rating breakdown, and a daily inquiry trend for the chart.

**Inquiries (`admin/inquiries.php`)** — search and filter by status, accept/reject/delete buttons, pagination, and a details modal that shows the full submission.

**Demo requests (`admin/demo_requests.php`)** — same idea as inquiries but for demo bookings: approve, deny, delete, with status counts at the top.

**Feedback (`admin/feedback.php`)** — toggle a review's visibility on/off, delete it, or manually add one yourself.

**Gallery (`admin/gallery.php`)** — add/edit/delete images, toggle visibility, with a live preview when you pick a new file before uploading.

**Events (`admin/events.php`)** — add/edit/delete events, toggle visibility, separate tabs for managing upcoming vs. past events, image preview on upload.

**Articles (`admin/articles.php`)** — add/edit/delete blog posts, toggle published status, image preview.

**Projects (`admin/projects.php`)** — add/edit/delete portfolio entries (client, industry, description, outcome), toggle visibility, image preview.

**Services (`admin/services.php`)** — add/edit/delete services, toggle visibility, and a manual sort order field so you can control the display order on the public site.

**Users (`admin/users.php`)** — add new admin accounts, change your own username/email or password, reset another admin's password, unlock a locked-out account, delete users.

**Logs (`admin/logs.php`)** — the activity log viewer: filterable list of everything in `admin_activity_log`, plus counters for today's logins, failed attempts, currently locked accounts, and a way to manually lock your own session.

## Folder layout

```
ai-solutions/
├── index.php, services.php, projects.php, gallery.php,
│   events.php, blog.php, contact.php, feedback.php
├── includes/
│   ├── db.php       (DB connection settings)
│   ├── header.php
│   └── footer.php
├── assets/
│   ├── css/         (style.css, home-effects.css, light-mode-overrides.css)
│   └── js/          (main.js)
├── uploads/
│   ├── articles/, events/, gallery/, hero/, projects/
└── admin/
    ├── login.php, logout.php, dashboard.php, inquiries.php,
    │   demo_requests.php, feedback.php, gallery.php, events.php,
    │   articles.php, projects.php, services.php, users.php, logs.php
    ├── css/         (admin.css, admin-violet.css, admin-overrides.css)
    └── includes/
        ├── header.php, footer.php
        └── auth.php (session guard for every admin page)
```

## Database tables at a glance

- `inquiries` — contact form submissions, status: pending/accepted/rejected
- `demo_requests` — demo bookings, status: pending/approved/denied
- `feedback` — customer reviews, with a visibility toggle
- `gallery` — gallery images, category + visibility
- `events` — company events, split by date into upcoming/past
- `articles` — blog posts, with a publish toggle
- `projects` — portfolio case studies
- `services` — service listings with manual sort order
- `admin_users` — admin accounts, password hashes, lockout state
- `admin_activity_log` — audit trail of logins, failed logins, lockouts, logouts

## A note on the folder name

The folder on disk is currently `ai-solutions-updated`. Branding everywhere in the code just says "AI-Solutions," so it'd be worth renaming the folder to `ai-solutions` for consistency. To do that:

1. Stop Apache so nothing has the folder locked.
2. Rename it — `mv ai-solutions-updated ai-solutions` (Mac/Linux) or right-click → Rename on Windows.
3. Restart Apache and update your browser URL.
4. Worth a quick check for any hardcoded path references in `.htaccess` files, though everything internally uses relative paths so it should just work.

## Things worth fixing before going live

- A lot of the SQL across both the public and admin pages is built by directly concatenating `$_POST`/`$_GET` values into the query string instead of using prepared statements. This is the biggest thing to clean up before this touches production — switching to `mysqli` prepared statements would close off a lot of SQL injection risk.
- No CSRF tokens on admin forms — add/edit/delete/toggle actions could be triggered by a forged request if an admin is logged in and visits a malicious page.
- Image uploads (gallery, events, articles, projects) don't validate file type before saving — worth adding an extension/MIME check.
- There's a leftover `admin/recaptcha-debug.log` file sitting in the admin folder. Should be deleted or gitignored, not something you want shipping to production.
- The default DB credentials (`root` / no password) are fine for local dev but obviously need to change for any real deployment.
- Each `uploads/` subfolder has its own `.htaccess` — worth double-checking these actually block PHP execution, so someone can't upload a malicious script disguised as an image.
- The login lockout system, bcrypt hashing, reCAPTCHA v3, and session timeout are already solid groundwork for security — the SQL injection and CSRF gaps above are really the main things left to close.