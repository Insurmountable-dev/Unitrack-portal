# UniTrack Portal

UniTrack Portal is a complete university student information management system developed as an academic integrated semester project. It provides secure, role-based access for students and administrators to manage student profiles, academic programmes and department enquiries.

The project uses procedural PHP, HTML5, CSS3, MySQL and XAMPP. It does not use JavaScript frameworks, Bootstrap, Tailwind, Laravel, Node.js or Composer dependencies.

## Table of contents

- [Project overview](#project-overview)
- [Features](#features)
- [Technology stack](#technology-stack)
- [Requirements](#requirements)
- [Project structure](#project-structure)
- [Installation](#installation)
- [Database configuration](#database-configuration)
- [Default accounts](#default-accounts)
- [Database structure](#database-structure)
- [Application routes](#application-routes)
- [Student guide](#student-guide)
- [Administrator guide](#administrator-guide)
- [Contact form](#contact-form)
- [Security](#security)
- [Responsive design](#responsive-design)
- [Testing guide](#testing-guide)
- [Troubleshooting](#troubleshooting)
- [Academic report](#academic-report)

## Project overview

UniTrack Portal supports:
 
- Student registration and account authentication
- Administrator and student role separation
- Student profile management
- Academic programme information
- Student enquiry submission and status tracking
- Administrator student-record management
- Programme management
- Public department information
- Department contact message submission
- Fully responsive navigation and layouts

After successful login, each role is sent directly to its dashboard:

| Account role | Default destination |
|---|---|
| Student | `http://localhost/unitrack-portal/student/dashboard.php` |
| Administrator | `http://localhost/unitrack-portal/admin/dashboard.php` |

## Features

### Public website

- University and department identity
- Utility bar with email, phone and office hours
- Sticky public navigation
- About department section
- Database-driven academic programmes
- Student services section
- PHP contact form
- Department contact details
- Full institutional footer
- Responsive mobile menu

### Student area

- Personal dashboard
- Profile viewing
- Profile editing
- Registration number display
- Assigned academic programme
- Enquiry totals and pending enquiry totals
- Recent enquiry history
- Enquiry submission
- Enquiry detail viewing
- CSS-only collapsible sidebar
- Student profile dropdown

### Administrator area

- Administrator dashboard
- Student, programme and enquiry statistics
- Resolved enquiry statistics
- Recent student registration table
- Student record search
- Manual student registration
- Student record viewing
- Student record editing
- Confirmed student deletion
- Academic programme CRUD
- Enquiry list
- Enquiry status updates
- Pending enquiry count badge
- CSS-only collapsible sidebar
- Back to overview links

## Technology stack

| Component | Technology |
|---|---|
| Server-side language | Procedural PHP |
| Markup | HTML5 |
| Styling | Custom CSS3 |
| Database | MySQL |
| PHP database API | MySQLi |
| Local server | XAMPP Apache |
| Database management | phpMyAdmin |

No JavaScript frameworks or external UI libraries are used.

## Requirements

- XAMPP for Windows or a compatible Apache/MySQL environment
- PHP 7.4 or newer
- Apache
- MySQL or MariaDB
- Modern browser
- Optional: Visual Studio Code

The application should not require internet access after installation.

## Project structure

```text
unitrack-portal/
├── index.php
├── README.md
├── REPORT.md
├── config/
│   ├── database.php
│   └── site.php
├── includes/
│   ├── auth_check.php
│   ├── footer.php
│   ├── header.php
│   ├── icons.php
│   ├── navbar.php
│   ├── sidebar.php
│   ├── student_helpers.php
│   ├── headers/
│   │   ├── public-header.php
│   │   ├── auth-header.php
│   │   ├── student-header.php
│   │   └── admin-header.php
│   └── sidebars/
│       ├── student-sidebar.php
│       └── admin-sidebar.php
├── auth/
│   ├── register.php
│   ├── login.php
│   └── logout.php
├── student/
│   ├── dashboard.php
│   ├── profile.php
│   └── edit-profile.php
├── records/
│   ├── index.php
│   ├── add.php
│   ├── view.php
│   ├── edit.php
│   └── delete.php
├── programmes/
│   ├── index.php
│   └── view.php
├── enquiries/
│   ├── index.php
│   ├── submit.php
│   └── view.php
├── admin/
│   ├── dashboard.php
│   └── students.php
├── assets/
│   ├── css/
│   │   ├── tokens.css
│   │   ├── base.css
│   │   ├── components.css
│   │   ├── layout-public.css
│   │   ├── layout-auth.css
│   │   ├── layout-app.css
│   │   └── responsive.css
│   ├── fonts/
│   └── images/
└── database/
    └── unitrack_db.sql
```

## Installation

### 1. Copy the project

For XAMPP on Windows:

```text
C:\xampp\htdocs\unitrack-portal
```

For the current Linux/XAMPP workspace:

```text
/opt/lampp/htdocs/Unitrack-Portal
```

The folder name and URL must match. The application is expected at:

```text
http://localhost/unitrack-portal/
```

### 2. Start XAMPP

Start:

- Apache
- MySQL

### 3. Import the database

Open:

```text
http://localhost/phpmyadmin
```

Import:

```text
database/unitrack_db.sql
```

The SQL script creates:

- `unitrack_db`
- `users`
- `students`
- `programmes`
- `enquiries`
- `contact_messages`
- Foreign keys
- Unique constraints
- Sample academic programmes
- The initial administrator account

### 4. Open UniTrack Portal

Open:

```text
http://localhost/unitrack-portal/
```

## Database configuration

Database settings are in `config/database.php`.

| Setting | Default |
|---|---|
| Host | `localhost` |
| Username | `root` |
| Password | Empty |
| Database | `unitrack_db` |
| Port | `3306` |

If XAMPP is configured with a MySQL password or different username, update `config/database.php`.

Do not expose database credentials on public pages.

## Default accounts

### Administrator

| Field | Value |
|---|---|
| Email | `admin@unitrack.local` |
| Password | `Admin@2026` |

The password is stored using PHP `password_hash()` and verified using `password_verify()`.

The initial administrator password should be changed after first deployment.

## Database structure

### users

Stores account credentials and roles.

- `user_id`
- `email`
- `password`
- `role`
- `created_at`

Allowed roles:

- `student`
- `admin`

### students

Stores student profile information.

- `student_id`
- `user_id`
- `registration_number`
- `first_name`
- `last_name`
- `gender`
- `date_of_birth`
- `phone`
- `county`
- `address`
- `programme_id`
- `created_at`
- `updated_at`

### programmes

Stores academic programmes.

- `programme_id`
- `programme_name`
- `programme_code`
- `description`
- `duration`

### enquiries

Stores student support enquiries.

- `enquiry_id`
- `student_id`
- `subject`
- `message`
- `status`
- `created_at`

Supported statuses:

- `Pending`
- `In Progress`
- `Resolved`

### contact_messages

Stores public department contact messages.

- `contact_id`
- `name`
- `email`
- `subject`
- `message`
- `created_at`

## Application routes

| Page | Route |
|---|---|
| Public homepage | `/index.php` |
| Login | `/auth/login.php` |
| Registration | `/auth/register.php` |
| Logout | `/auth/logout.php` |
| Student dashboard | `/student/dashboard.php` |
| Student profile | `/student/profile.php` |
| Edit student profile | `/student/edit-profile.php` |
| Administrator dashboard | `/admin/dashboard.php` |
| Student management | `/admin/students.php` |
| Student record view | `/records/view.php?id=STUDENT_ID` |
| Student record edit | `/records/edit.php?id=STUDENT_ID` |
| Student record delete | `/records/delete.php?id=STUDENT_ID` |
| Programme management | `/programmes/index.php` |
| Programme view | `/programmes/view.php?id=PROGRAMME_ID` |
| Enquiry list | `/enquiries/index.php` |
| Submit enquiry | `/enquiries/submit.php` |
| Enquiry view | `/enquiries/view.php?id=ENQUIRY_ID` |

## Student guide

### Register

Open:

```text
http://localhost/unitrack-portal/auth/register.php
```

Enter:

- Email
- Registration number
- First name
- Last name
- Gender
- Optional date of birth
- Optional phone number
- Optional county
- Optional address
- Academic programme
- Password
- Password confirmation

### Login

Open:

```text
http://localhost/unitrack-portal/auth/login.php
```

Students are redirected directly to:

```text
http://localhost/unitrack-portal/student/dashboard.php
```

### Student functions

Students can:

- View dashboard statistics
- View profile information
- Edit allowed profile fields
- View academic programme information
- Submit enquiries
- Review submitted enquiry statuses
- Logout

## Administrator guide

### Login

Use the default administrator credentials listed above.

Administrators are redirected directly to:

```text
http://localhost/unitrack-portal/admin/dashboard.php
```

### Administrator functions

Administrators can:

- View dashboard statistics
- Search student records
- Register students manually
- View individual student records
- Edit student records
- Confirm deletion before removing records
- Add, view, edit and delete programmes
- View all student enquiries
- Change enquiry statuses
- View the real pending enquiry count

## Contact form

The public homepage contains a server-side contact form.

Required fields:

- Name
- Email
- Subject
- Message

Messages are stored in `contact_messages`.

The form uses:

- CSRF protection
- Server-side validation
- Prepared MySQLi statements
- Output escaping

## Security

The project includes:

- `password_hash()` password storage
- `password_verify()` login verification
- PHP session authentication
- Session ID regeneration after login
- Role-based access checks
- Prepared MySQLi statements
- CSRF tokens for state-changing forms
- Server-side input validation
- `htmlspecialchars()` output escaping
- Confirmation pages for destructive operations
- POST requests for deletion
- HTTP-only session cookies
- Strict session mode

## UI and responsive design

The interface uses a warm institutional brown and cream visual system.

### Main colours

| Colour | Value | Use |
|---|---|---|
| Espresso brown | `#3B2418` | Sidebar and headings |
| Warm brown | `#6B4128` | Primary actions |
| Light brown | `#9A6B47` | Hover accents |
| Cream | `#FAF5EE` | Page background |
| Surface | `#FFFFFF` | Cards and panels |
| Text | `#2A1D15` | Main text |
| Gold | `#C89B3C` | Markers and accents |
| Forest green | `#2F6B4F` | Success states |
| Terracotta | `#B3402F` | Danger states |
| Warning amber | `#B7791F` | In Progress states |

### CSS structure

- `tokens.css` - colours, spacing and typography variables
- `base.css` - reset and typography
- `components.css` - buttons, forms, tables and cards
- `layout-public.css` - public website layout
- `layout-auth.css` - login and registration layout
- `layout-app.css` - student and administrator application layout
- `responsive.css` - final responsive breakpoints

### Responsive breakpoints

| Device range | Width |
|---|---|
| Small mobile | 320px–374px |
| Standard mobile | 375px–575px |
| Large mobile | 576px–767px |
| Tablet/iPad | 768px–1023px |
| Laptop | 1024px–1279px |
| Desktop | 1280px–1919px |
| Large desktop | 1920px and above |

The responsive system includes:

- Mobile sidebars
- CSS-only desktop sidebar collapse
- Tablet grid reflow
- Four-column desktop cards
- Two-column tablet cards
- Single-column mobile cards
- Responsive forms
- Scrollable table containers
- Fluid typography
- Minimum-width overflow protection

## Testing guide

### Test student registration

1. Open the registration page.
2. Enter unique account and profile details.
3. Submit the form.
4. Confirm the user and student records exist in phpMyAdmin.
5. Log in using the registered email and password.
6. Confirm direct navigation to the student dashboard.

### Test student features

1. Open the dashboard.
2. Confirm the registration number is readable.
3. View the profile.
4. Edit and save profile details.
5. View the assigned academic programme.
6. Submit an enquiry.
7. Confirm the enquiry appears in the student's history.

### Test administrator features

1. Log in with the administrator account.
2. Confirm direct navigation to the administrator dashboard.
3. Search for a student.
4. Register a student manually.
5. View and edit the student record.
6. Confirm the delete process.
7. Add or edit a programme.
8. Change an enquiry status.

### Test public contact form

1. Open the homepage.
2. Scroll to the contact section.
3. Enter name, email, subject and message.
4. Submit the form.
5. Confirm the success message appears.
6. Confirm the message exists in `contact_messages`.

### Test viewport sizes

Test at:

- 320px
- 360px
- 375px
- 390px
- 430px
- 576px
- 768px
- 820px
- 1024px
- 1280px
- 1440px
- 1920px

Verify:

- No page-level horizontal overflow
- Tables remain inside their wrappers
- Mobile navigation works
- Registration fields become one column
- Contact cards reflow correctly
- Sidebar collapse controls remain accessible
- Buttons do not overlap or escape containers

## Troubleshooting

### Database connection failure

- Confirm Apache and MySQL are running.
- Confirm `unitrack_db` exists.
- Import `database/unitrack_db.sql`.
- Verify credentials in `config/database.php`.

### Page not found

- Confirm Apache is running.
- Confirm the project is at `C:\xampp\htdocs\unitrack-portal`.
- Open `http://localhost/unitrack-portal/`.

### Login redirect does not work

- Confirm cookies are enabled.
- Clear localhost cookies.
- Confirm the account role is `student` or `admin`.
- Confirm the login password is correct.

### Session expired message

- Refresh the login or registration page.
- Enable cookies for localhost.
- Clear old UniTrack session cookies.
- Confirm PHP session storage is writable.

### SQL import error

- Use phpMyAdmin to import the complete SQL file.
- Confirm no conflicting database exists.
- Drop an incomplete `unitrack_db` database and import again.

### Responsive layout appears blank

- Confirm all CSS files are linked by `includes/header.php`.
- Confirm [responsive.css](/opt/lampp/htdocs/Unitrack-Portal/assets/css/responsive.css) loads after the layout stylesheets.
- Clear browser cache.
- Open the browser developer tools and inspect for CSS loading errors.

## Academic report

The laboratory and project report source is available in [REPORT.md](/opt/lampp/htdocs/Unitrack-Portal/REPORT.md).

It includes the project overview, objectives, system design, database structure, implementation summary, testing observations and report-style review material.
