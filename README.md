# ExamiGuard role and authentication UI prototype

A responsive frontend-only ExamiGuard mockup built with PHP templates, CSS, and vanilla JavaScript. It presents exactly three roles: **Student**, **Professor**, and **Administrator**. Login, registration, and role-based pages are simulated in the current browser tab. No database, server-side authentication, account creation, email, class-code validation, or API integration is connected.

The project separates app configuration, route metadata, demo fixtures, reusable layouts, UI scripts, and a future API client so a backend can be added without coupling it to page templates. The API client is not currently called by the prototype.

## Run locally

### XAMPP

1. Keep this folder at `C:\xampp\htdocs\EXAMIGUARD`.
2. Start Apache in the XAMPP Control Panel.
3. Open `http://localhost/EXAMIGUARD/`. The site opens at the sign-in page.

### PHP development server

From the project directory, run:

```powershell
php -S localhost:8000
```

Then open `http://localhost:8000/`.

## Demo sign-in accounts

All accounts use the demo password `Demo123!`. Enter the account's institutional email and password; the matching role is detected automatically.

| Role | Name | Institutional email |
|---|---|---|
| Student | Alex Reyes | `reyes_alex@plpasig.edu.ph` |
| Student | Sofia Dela Cruz | `delacruz_sofia@plpasig.edu.ph` |
| Student | Chloe Garcia | `garcia_chloe@plpasig.edu.ph` |
| Professor | Andrea Mendoza | `mendoza_andrea@plpasig.edu.ph` |
| Professor | Daniel Ramos | `ramos_daniel@plpasig.edu.ph` |
| Professor | Nina Castillo | `castillo_nina@plpasig.edu.ph` |
| Administrator | Leslie Navarro | `navarro_leslie@plpasig.edu.ph` |
| Administrator | Rafael Villanueva | `villanueva_rafael@plpasig.edu.ph` |
| Administrator | Patricia Cruz | `cruz_patricia@plpasig.edu.ph` |

All nine active accounts use the demo password `Demo123!`. Sofia's account demonstrates a pending class enrollment. `santos_jordan@plpasig.edu.ph` remains available for the deactivated-account screen.

Professor and Admin sign-in checks the staff allowlist, which contains all listed staff demo accounts. Professor registration checks the same sample allowlist. Admin registration is not available publicly; the Admin registration tab explains the authorized provisioning process.

## Authentication and role flows

- **Sign in** — One email/password form detects the matching account role and opens its dashboard; password visibility, validation feedback, and password recovery are included.
- **Student provisioning** — public student registration is disabled. Professors import the official Excel or CSV roster for a class, which becomes the source for student accounts and enrollment.
- **Professor registration** — staff email must match an active Professor allowlist entry before the simulated verification step.
- **Admin registration** — closed to public self-registration.
- **Additional states** — registration complete, email verification pending, forgot/reset password, deactivated account, unauthorized workspace, and sign-in error.
- **Role workspaces** — separate Student, Professor, and Administrator navigation and dashboards. The Professor workspace includes a dedicated Incident Queue entry. The detected role is checked against the current tab’s simulated role before showing a protected prototype route.
- **Monitoring and incident review** — Live Monitor and Incident Queue are separate section-first views. Live Monitor shows demo attempts and recent activity; Incident Queue provides severity/status filters and an incident review drawer. Neither view is connected to realtime channels or a backend.

## Dashboard data

The Student, Professor, and Administrator dashboards show empty states because this UI prototype has no database connection. Their cards, sidebar, and notification preview do not display fabricated records or counts. Some non-dashboard feature screens retain sample records to demonstrate their layouts and filters; these are not live data.

## Project tree

```text
EXAMIGUARD/
├── assets/
│   ├── css/
│   │   └── styles.css
│   └── js/
│       ├── app.js
│       ├── services/
│       │   ├── api-client.js
│       │   └── auth-service.js
│       └── ui/
│           └── form-feedback.js
├── config/
│   ├── app.php
│   └── routes.php
├── data/
│   └── demo-data.php
├── includes/
│   ├── helpers.php
│   └── layout/
│       ├── sidebar.php
│       └── topbar.php
├── pages/
│   ├── access.php
│   ├── audit-logs.php
│   ├── classes.php
│   ├── dashboard.php
│   ├── deactivated.php
│   ├── exams.php
│   ├── forgot-password.php
│   ├── join-attempts.php
│   ├── login-error.php
│   ├── login.php
│   ├── incident-queue.php
│   ├── monitoring.php
│   ├── my-results.php
│   ├── notifications.php
│   ├── professor-assignments.php
│   ├── professor-dashboard.php
│   ├── profile.php
│   ├── questions.php
│   ├── register.php
│   ├── registered.php
│   ├── reports.php
│   ├── reset-password.php
│   ├── staff-access.php
│   ├── student-classes.php
│   ├── student-dashboard.php
│   ├── students.php
│   ├── unauthorized.php
│   ├── upcoming-exams.php
│   └── verify-email.php
├── index.php
└── README.md
```

### Key file responsibilities

- `index.php` loads configuration, demo fixtures, the selected route template, and shared layout.
- `config/app.php` stores app-wide settings and the three role labels/dashboard routes; `config/routes.php` maps URL slugs to templates, layouts, and role requirements.
- `data/demo-data.php` contains UI-only fixture records, including demo accounts and staff allowlist entries.
- `includes/layout/` contains shared navigation/layout PHP; `includes/helpers.php` provides shared escaping, icons, and display helpers.
- `assets/js/services/auth-service.js` owns the simulated browser-session authentication and form flows; it is not production authentication.
- `assets/js/services/api-client.js` provides a reusable JSON HTTP/CRUD boundary for a future API. It has no endpoint configured and does not access a database.
- `assets/js/app.js` handles shared page interactions; `assets/js/ui/form-feedback.js` provides reusable form feedback.
- `pages/` contains the role pages and authentication-state templates; `monitoring.php` is the section-gated live monitor and `incident-queue.php` is the separate section-gated incident review workflow. `assets/css/styles.css` contains the responsive design system and page styles.

## More UI interactions

The prototype includes responsive role navigation, in-tab role state, show/hide password, registration format checks, staff allowlist feedback, sign-out, student class-code demo outcomes, table/search filters, exam creation UI, activity review state, empty notification states, CSV export, and lightweight scroll reveals with staggered card entrances. Scroll reveals initialize on every rendered route, observe newly inserted content, use the browser's `IntersectionObserver`, require no animation dependency, and are disabled when reduced motion is requested.

For production, connect authentication and every protected operation to trusted server-side workflows. The browser-side role check and sample allowlist are for demonstration only and must not be used as access control. The server must authorize every protected route and data operation; the frontend API client alone does not provide security.
