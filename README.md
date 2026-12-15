# UniTrack Portal

UniTrack Portal is a university student information management system developed as an academic integrated semester project. It provides a secure web interface for students and administrators to manage student records, academic programmes and department enquiries.

The system is built with procedural PHP and MySQL/MySQLi using XAMPP. It does not use JavaScript, a PHP framework, Composer, Bootstrap or external backend libraries.

## Features

### Student features

- Student account registration
- Student login and logout
- Personal dashboard
- Profile viewing and editing
- Academic programme viewing
- Enquiry submission
- Enquiry history and status viewing

### Administrator features

- Administrator dashboard
- Student, programme and enquiry statistics
- Student record search
- Manual student registration
- Individual student record viewing
- Student record editing
- Confirmed student record deletion
- Academic programme creation, viewing, editing and deletion
- Enquiry viewing and status updates

## Technology stack

- PHP procedural code
- HTML5
- CSS3
- MySQL
- MySQLi prepared statements
- Apache through XAMPP
- phpMyAdmin

## Project structure

```text
unitrack-portal/
├── index.php
├── README.md
├── config/
│   └── database.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   ├── sidebar.php
│   ├── auth_check.php
│   └── student_helpers.php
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
│   └── images/
└── database/
    └── unitrack_db.sql
```

## Requirements

- XAMPP with Apache and MySQL
- PHP 7.4 or newer
- A browser such as Chrome, Edge or Firefox
- phpMyAdmin

No internet connection or package installation is required after XAMPP is configured.

## Installation

### 1. Copy the project

Copy the project folder to the XAMPP web directory:

```text
C:\xampp\htdocs\unitrack-portal
```

For this Linux development workspace, the equivalent project path is:

```text
/opt/lampp/htdocs/Unitrack-Portal
```

### 2. Start XAMPP services

Start:

- Apache
- MySQL

### 3. Create the database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Import:

```text
database/unitrack_db.sql
```

The script:

- Creates the `unitrack_db` database
- Creates `users`, `students`, `programmes` and `enquiries`
- Uses InnoDB tables and `utf8mb4`
- Adds foreign keys and unique constraints
- Inserts sample academic programmes
- Creates the initial administrator account

### 4. Open the application

```text
http://localhost/unitrack-portal/
```

## Default configuration

### Database defaults

The database settings are in `config/database.php`:

| Setting | Default |
|---|---|
| Host | `localhost` |
| Username | `root` |
| Password | Empty |
| Database | `unitrack_db` |
| Port | `3306` |

If XAMPP or MySQL has a custom username or password, update `config/database.php`. Do not expose these credentials in public pages.

### Default administrator account

| Field | Value |
|---|---|
| Email | `admin@unitrack.local` |
| Password | `Admin@2026` |

The password is stored using PHP `password_hash()` and should be changed after first login or before deployment.

## Database structure

### users

Stores login credentials and account roles.

- `user_id`
- `email`
- `password`
- `role`
- `created_at`

### students

Stores student profile and programme information.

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

Stores academic programme records.

- `programme_id`
- `programme_name`
- `programme_code`
- `description`
- `duration`

### enquiries

Stores student enquiries and administrative status.

- `enquiry_id`
- `student_id`
- `subject`
- `message`
- `status`
- `created_at`

## Application usage

### Register as a student

Open:

```text
http://localhost/unitrack-portal/auth/register.php
```

Enter an email address, password, registration number and personal details.

### Login

Open:

```text
http://localhost/unitrack-portal/auth/login.php
```

The system directs students to the student dashboard and administrators to the administrator dashboard based on the account role.

### Logout

Use the **Logout** link in the navigation bar. The server clears the session and deletes the session cookie.

## Security implementation

- Passwords are stored using `password_hash()`
- Passwords are checked using `password_verify()`
- Sessions are regenerated after successful login
- Protected pages verify login and role
- State-changing forms use CSRF tokens
- SQL inputs use MySQLi prepared statements
- Dynamic output uses `htmlspecialchars()`
- Delete actions use POST requests and confirmation pages
- Database credentials are kept in `config/database.php`
- Session cookies use HTTP-only and SameSite settings

## UI and responsiveness

The interface uses a navy blue and white academic dashboard theme and custom CSS in:

```text
assets/css/style.css
assets/css/auth.css
assets/css/dashboard.css
assets/css/responsive.css
```

The layout adapts to desktop, tablet and mobile screen sizes.

## Testing guide

### Test student registration

1. Open the registration page.
2. Enter unique student details.
3. Submit the form.
4. Confirm that the account and student record appear in phpMyAdmin.
5. Log in using the registered email and password.

### Test student features

1. Open the student dashboard.
2. View personal profile information.
3. Edit profile details.
4. View the assigned academic programme.
5. Submit an enquiry.
6. Verify the enquiry appears in the student's enquiry list.

### Test administrator features

1. Log in with the default administrator account.
2. Open the administrator dashboard.
3. Search for a student.
4. View, edit or delete a student record.
5. Open the programme management page.
6. Add or edit a programme.
7. Open the enquiries page.
8. Change an enquiry status.

## Troubleshooting

### Database connection failure

- Confirm MySQL is running in XAMPP.
- Confirm `unitrack_db` was imported.
- Check `config/database.php`.
- Check database credentials in phpMyAdmin.

### Page not found

- Confirm Apache is running.
- Confirm the project is at `C:\xampp\htdocs\unitrack-portal`.
- Open `http://localhost/unitrack-portal/`.

### Login fails

- Confirm the student account exists in phpMyAdmin.
- Verify the administrator credentials.
- Confirm the password is not plain text.
- If a newly imported database was created, re-import `database/unitrack_db.sql`.

### SQL import errors

- Confirm phpMyAdmin is using MySQL or MariaDB.
- Import `unitrack_db.sql` completely.
- Ensure no old `unitrack_db` database conflicts with the import.
