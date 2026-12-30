# Student Learning Management System

A web-based Student Learning Management System (LMS) developed with PHP and MySQL to support the management of students, courses, educational materials, exercises, quizzes, and academic grades.

This project provides separate interfaces for administrators and students, making it possible to manage educational activities through a centralized web application.

## Screenshots

### Dashboard
![Dashboard](screenshots/dashboard.jpg)

### Student Management
![Students](screenshots/students.jpg)

### Course Management
![Courses](screenshots/courses.jpg)

### Tests and Quizzes
![Tests](screenshots/tests.jpg)

## Features

- **Student Management:** Register, view, update, and manage student accounts.
- **Course Management:** Create, view, update, and delete courses.
- **Educational Materials:** Manage and provide learning materials.
- **Exercise Management:** Create exercises and manage student submissions.
- **Quiz Management:** Create and manage quizzes.
- **Grade Management:** Record and review student grades.
- **Separate User Interfaces:** Dedicated administrative and student sections.
- **Authentication:** Login and session-based access management.

## Technology Stack

- PHP
- MySQL
- PDO
- JavaScript
- jQuery
- Bootstrap
- HTML5
- CSS3

## Project Structure

```text
student-learning-management-system/
├── admin/          # Administrative panel
├── config/         # Application configuration
├── libs/           # CSS, JavaScript, fonts and assets
├── objects/        # Core application classes
├── screenshots/    # Application screenshots
├── uploads/        # Upload directory
├── users/          # Student-facing functionality
├── index.php       # Application entry point
└── web.config
```

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/mohsen-sojoudi/student-learning-management-system.git
   ```

2. Move the project into your local web server directory, such as `htdocs` in XAMPP.

3. Create a MySQL database for the application.

4. Configure the database connection:

   - Open `config/database.example.php`.
   - Set your database host, database name, username, and password.
   - Save a configured copy as `config/database.php`.

5. Configure the database schema required by the application.

6. Start Apache and MySQL, then open the project in your browser:

   ```text
   http://localhost/students/
   ```

## Configuration and Security

The local database configuration file and database backup files are excluded from version control.

Never commit real database credentials, student records, or other private information to the repository.

## Project Purpose

This project demonstrates practical experience in developing PHP and MySQL-based educational management applications, including user management, course administration, assessment workflows, and database-driven web development.

---

**Developed by:** Mohsen Sojoudi  
**GitHub:** [mohsen-sojoudi](https://github.com/mohsen-sojoudi)