# Integrated Semester Laboratory Report

## Student Details

| Field                      | Details                                                   |
|---                         |  ---                                                      |
| Name                       | KEVIN NJOROGE KARIUKI                                     |
| Registration Number        | C026-01-0966/2025                                         |
| Project                    | UniTrack Portal                                           |
| Institution                | Amani Highlands University                                |
| Department                 | Department of Computer Science and Information Technology |

---

## 1. Experiment Number and Title

**Experiment Number:** 01

**Experiment Title:** Design and Development of a University Student Information Management Portal

**Project Title:** UniTrack Portal – University Student Information Management System

---

## 2. Date of Experiment

**Date:** Tuesday, 15 December 2026

**Time:** 8:00 AM – 11:00 AM

---

## 3. Aim of the Experiment

The aim of this experiment was to design and develop a secure, responsive and functional university student information management system using procedural PHP, HTML5, CSS3 and MySQL.

The system provides a centralized platform for:

- Student registration and authentication
- Student dashboard access
- Student profile management
- Academic programme information
- Student enquiry submission
- Administrator monitoring and management
- Student record CRUD operations
- Public department contact information

---

## 4. Specific Learning Objectives

After completing the experiment, the student was expected to:

1. Understand dynamic web application development using procedural PHP.
2. Design an organized PHP project directory structure.
3. Integrate PHP with MySQL using MySQLi.
4. Design and implement a normalized database using InnoDB tables.
5. Use phpMyAdmin to create, import and manage database structures.
6. Implement student registration and login.
7. Apply PHP password hashing and password verification.
8. Implement and protect sessions.
9. Implement role-based access control for students and administrators.
10. Implement Create, Read, Update and Delete operations.
11. Prevent SQL injection using prepared statements.
12. Implement CSRF protection and server-side validation.
13. Escape dynamic output using `htmlspecialchars()`.
14. Create a responsive interface using custom HTML and CSS.
15. Test the application locally using XAMPP Apache and MySQL.

---

## 5. Required Software and Equipment

| Software or Equipment | Purpose |
|---|---|
| XAMPP | Apache and MySQL local development environment |
| Apache | Hosting the PHP application |
| MySQL or MariaDB | Data storage |
| phpMyAdmin | Database import and management |
| PHP | Server-side application processing |
| MySQLi | PHP database interaction |
| HTML5 | Web page structure |
| CSS3 | Layout and presentation |
| Visual Studio Code | Source code development |
| Web browser | Application testing and screenshots |
| Git | Source control |
| Computer | Development and testing |

---

## 6. Background Theory

### 6.1 University Student Information Management System

A University Student Information Management System is a web application that stores, organizes, retrieves and manages student information and academic records.

The system improves access to information and reduces the repetitive and error-prone processes associated with manual records.

### 6.2 Procedural PHP

Procedural PHP organizes functionality into sequential instructions and reusable functions. It is suitable for this project because it demonstrates:

- Form processing
- Database interaction
- Session management
- Server-side validation
- Direct role-based access control

### 6.3 HTML and CSS

HTML defines semantic page structure, including headings, forms, tables and navigation.

CSS controls spacing, colours, typography, layout and responsive behavior. The portal uses custom CSS with CSS Grid, Flexbox and media queries.

### 6.4 MySQL

MySQL provides persistent storage for:

- User accounts
- Student profiles
- Academic programmes
- Student enquiries
- Public contact messages

The database uses primary keys, unique constraints, foreign keys and InnoDB.

### 6.5 CRUD Operations

CRUD stands for:

- **Create:** Add student, programme, enquiry or contact records.
- **Read:** Retrieve records for dashboards and detail pages.
- **Update:** Modify student profiles or enquiry statuses.
- **Delete:** Remove records with confirmation and CSRF protection.

### 6.6 Authentication and Sessions

Authentication verifies the identity of a user through an email and password.

Passwords are stored using `password_hash()` and verified using `password_verify()`.

PHP sessions maintain login state between pages. After login, session IDs are regenerated to reduce session fixation risks.

### 6.7 Database Security

Prepared statements separate SQL instructions from user-supplied values. This prevents SQL injection.

Output is escaped before it is inserted into HTML. CSRF tokens protect state-changing forms.

---

## 7. Experimental Procedure

The practical implementation was completed using the following procedure:

1. Install and start XAMPP Apache and MySQL.
2. Create the project directory inside the XAMPP web root.
3. Create the database `unitrack_db`.
4. Import `database/unitrack_db.sql` through phpMyAdmin.
5. Configure the MySQLi connection in `config/database.php`.
6. Create separate directories for authentication, students, records, programmes, enquiries and administrators.
7. Create reusable header, navigation, sidebar and footer includes.
8. Implement session and role checks in `includes/auth_check.php`.
9. Implement student registration and login.
10. Implement password hashing and verification.
11. Implement the student dashboard and profile pages.
12. Implement student record CRUD operations.
13. Implement academic programme management.
14. Implement enquiry submission and status updates.
15. Implement the public contact form.
16. Apply the institutional CSS design system.
17. Add responsive CSS for mobile, tablet, laptop and desktop screens.
18. Test authentication, authorization, CRUD operations and database integrity.
19. Capture screenshots of completed pages.
20. Document the system in `README.md` and `REPORT.md`.

---

## 8. Source Code and Implementation

### 8.1 Project Structure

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
│   ├── header.php
│   ├── footer.php
│   ├── icons.php
│   └── headers/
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
│   └── css/
└── database/
    └── unitrack_db.sql
```

### 8.2 Database Tables

The database contains:

| Table | Purpose |
|---|---|
| `users` | Login credentials and roles |
| `students` | Student personal and academic information |
| `programmes` | Academic programme records |
| `enquiries` | Student-submitted enquiries |
| `contact_messages` | Public website contact submissions |

All tables use InnoDB and UTF-8 multibyte character encoding.

The relationships are:

- One user can have one student profile.
- One student can belong to one programme.
- One student can submit many enquiries.
- Student deletion also removes the associated login account.

### 8.3 Database Connection

The database connection is implemented in `config/database.php` using MySQLi:

```php
$mysqli = mysqli_init();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$mysqli->real_connect(
    DB_HOST,
    DB_USER,
    DB_PASSWORD,
    DB_NAME,
    DB_PORT
);

$mysqli->set_charset("utf8mb4");
```

### 8.4 Authentication

Successful login stores the following session values:

```php
$_SESSION['user_id'] = (int) $user['user_id'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];
```

The session ID is regenerated after login:

```php
session_regenerate_id(true);
```

Password storage uses PHP password hashing:

```php
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
```

Password verification uses:

```php
password_verify($password, $storedPasswordHash);
```

### 8.5 Prepared Statements

Database queries use MySQLi prepared statements:

```php
$statement = $mysqli->prepare(
    "SELECT user_id, email, password, role
     FROM users
     WHERE email = ?"
);

$statement->bind_param("s", $email);
$statement->execute();
```

### 8.6 Session and Role Protection

Protected pages use:

```php
require_login();
```

Student and administrator pages use role verification:

```php
require_role("student");
require_role("admin");
```

### 8.7 CSRF Protection

The application creates a CSRF token stored in the session:

```php
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
```

Submitted state-changing forms use the hidden `csrf_token` field. The server verifies it before database operations.

### 8.8 Responsive Interface

The interface uses custom CSS variables and media queries.

Responsive breakpoints cover:

- 320px–374px
- 375px–575px
- 576px–767px
- 768px–1023px
- 1024px–1279px
- 1280px and above
- 1920px large displays

The layout uses Flexbox, CSS Grid and `minmax()` to prevent overflow and support mobile, tablet and desktop screens.

---

## 9. Screenshots of Results

The actual screenshots are stored inside the `screenshots` folder.

### 9.1 Public Homepage Screenshots

#### Figure 1: UniTrack public homepage

![UniTrack public homepage](screenshots/main-dashboard/1.Home-page.png)

#### Figure 2: About the department section

![About department section](screenshots/main-dashboard/2.about-section.png)

#### Figure 3: Academic programmes section

![Academic programmes section](screenshots/main-dashboard/3.Programmes-section.png)

#### Figure 4: Department contact section

![Department contact section](screenshots/main-dashboard/4.contact-section.png)

#### Figure 5: Public website footer

![Public website footer](screenshots/main-dashboard/5.footer-section.png)

### 9.2 Student Screenshots

#### Figure 6: Student account creation

![Student account creation](screenshots/student/1.create-account.png)

#### Figure 7: Student account creation form

![Student account creation form](screenshots/student/1.create-account-2.png)

#### Figure 8: Student login page

![Student login page](screenshots/student/2login.png)

#### Figure 9: Student login screen

![Student login screen](screenshots/student/3.student-login.png)

#### Figure 10: Student dashboard

![Student dashboard](screenshots/student/4.student-dashbard.png)

#### Figure 11: Student personal information

![Student personal information](screenshots/student/4student-personal-info.png)

#### Figure 12: Student enquiry interface

![Student enquiry interface](screenshots/student/1.student-enquiry.png)

### 9.3 Administrator Screenshots

#### Figure 13: Administrator login

![Administrator login](screenshots/admin/1.admi-login.png)

#### Figure 14: Administrator dashboard

![Administrator dashboard](screenshots/admin/2.admin-dashboard.png)

#### Figure 15: Administrator student records

![Administrator student records](screenshots/admin/3.admin-student-records.png)

#### Figure 16: Academic programme management

![Academic programme management](screenshots/admin/4.admin-academic-programmes.png)

#### Figure 17: Academic programme form

![Academic programme form](screenshots/admin/5.admin-academi-program-form.png)

#### Figure 18: Student academic programme information

![Student academic programme information](screenshots/admin/student-academi-programme.png)

---

## 10. Testing and Observations

### 10.1 Test Plan

| Test | Procedure | Expected Result |
|---|---|---|
| XAMPP startup | Start Apache and MySQL | Both services run successfully |
| Database import | Import `unitrack_db.sql` | Database and tables are created |
| Homepage | Open the project URL | Public homepage loads |
| Student registration | Submit valid registration details | User and student records are saved |
| Duplicate registration | Repeat an existing email or registration number | Validation prevents duplication |
| Student login | Enter valid student credentials | Student dashboard opens directly |
| Administrator login | Enter administrator credentials | Administrator dashboard opens directly |
| Invalid login | Enter incorrect credentials | Error message is displayed |
| Protected page | Open a dashboard without login | User is redirected to login |
| Student profile edit | Submit valid profile changes | Student information is updated |
| Student search | Search by name or registration number | Matching records are returned |
| Student deletion | Submit deletion confirmation | Student and account are removed |
| Enquiry submission | Submit a valid enquiry | Enquiry is stored as Pending |
| Enquiry status update | Change status to Resolved | Status is updated |
| Public contact form | Submit valid contact details | Contact message is stored |
| Mobile layout | Resize to 320px–375px | No page-level horizontal overflow |
| Tablet layout | Resize to 768px–820px | Sections reflow into usable columns |
| Desktop layout | Test at 1280px–1920px | Full-width layouts remain balanced |

### 10.2 Test Observations

- Apache and MySQL can serve the application through XAMPP.
- Public, authentication, student and administrator routes use role-appropriate layouts.
- The SQL script creates all required database tables.
- Prepared statements prevent direct SQL injection through form values.
- Student and administrator login should redirect directly to their respective dashboards.
- Responsive CSS provides tablet and mobile reflow.
- Tables use horizontal scrolling inside their own wrappers where required.
- Sidebar drawers use CSS checkbox techniques and do not require JavaScript.

---

## 11. Challenges Encountered and Solutions

### 11.1 Session Expiration

**Challenge:** The browser sometimes reported that a session or CSRF token had expired.

**Solution:** Session cookie settings were standardized, the cookie path was set to `/`, the cookie name was made explicit and session startup was configured before CSRF token generation.

### 11.2 Layout Spacing and Overflow

**Challenge:** Content cards, dashboard tables and form groups did not fit consistently on mobile or iPad screens.

**Solution:** Shared CSS was updated to use `min-width: 0`, `max-width: 100%`, CSS Grid, Flexbox, fluid clamp typography and explicit 320px–1920px breakpoints.

### 11.3 Header Style Leakage

**Challenge:** Shared header styles affected public, authentication, student and administrator areas.

**Solution:** The project was divided into separate public, authentication, student and administrator header partials and layout stylesheets.

### 11.4 Student and Administrator Sidebar Handling

**Challenge:** Both desktop sidebars required collapse and mobile drawer behavior.

**Solution:** Separate student and administrator sidebars were created using CSS-only checkbox controls.

### 11.5 Database Relationship Management

**Challenge:** Deleting users or students could create orphaned records.

**Solution:** Foreign keys were created with appropriate cascade or set-null behavior, and deletion operations were performed within transactions.

### 11.6 Public Contact Layout

**Challenge:** Long email addresses and address text made contact cards difficult to read.

**Solution:** The contact section was changed into readable text rows and four responsive desktop cards with appropriate wrapping and tablet/mobile reflow.

---

## 12. Conclusion

UniTrack Portal was implemented as a complete procedural PHP and MySQL student information management system.

The project demonstrates:

- Dynamic web development
- Database design
- Prepared SQL operations
- Authentication and session management
- Role-based authorization
- CRUD functionality
- Server-side validation
- CSRF protection
- Responsive interface design
- Public, student and administrator workflows

The use of XAMPP and phpMyAdmin allows the system to run in a local academic environment without external frameworks or package dependencies.

The application satisfies the laboratory objectives and provides a reusable foundation for university student information management.

---

## 13. Review Questions and Answers

### Q1. What is a Student Information Management System?

A Student Information Management System is a computerized application that stores, organizes, retrieves and manages student information and academic records.

### Q2. What is the purpose of PHP in web development?

PHP is a server-side language used to process requests, handle form submissions, manage sessions and communicate with databases.

### Q3. What is the role of MySQL in the system?

MySQL stores persistent application data such as users, student profiles, programmes, enquiries and contact messages.

### Q4. What is XAMPP?

XAMPP is a local development environment that provides Apache, PHP and MySQL-compatible database services.

### Q5. What is phpMyAdmin?

phpMyAdmin is a browser-based database administration tool used to create databases, import SQL files and manage tables.

### Q6. What are CRUD operations?

CRUD means:

- Create
- Read
- Update
- Delete

### Q7. What is the purpose of PHP sessions?

Sessions maintain authenticated information across multiple requests and protect restricted pages.

### Q8. What is the difference between HTML and CSS?

HTML defines the structure and content of a page. CSS controls presentation, spacing, typography, colours and responsive layout.

### Q9. Why are prepared statements important?

Prepared statements separate SQL instructions from user values. They reduce SQL injection risk and improve database security.

### Q10. Why is database normalization important?

Normalization reduces duplicated data and organizes information into related tables for improved consistency and maintainability.

### Q11. What is role-based access control?

Role-based access control allows users to access pages according to their assigned role, such as student or administrator.

### Q12. What is CSRF protection?

CSRF protection uses a secret session token to verify that state-changing form requests originate from the application.

### Q13. What does `password_hash()` do?

`password_hash()` converts a password into a secure one-way hash before it is stored.

### Q14. How is an administrator distinguished from a student?

The account role is stored in the `users.role` column. Protected pages verify that role before allowing access.

### Q15. Why are responsive layouts important?

Responsive layouts allow the application to remain readable and usable on mobile phones, tablets, laptops and desktop displays.
