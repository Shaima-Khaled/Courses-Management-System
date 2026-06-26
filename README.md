# Courses Management System

## Project Overview

The Courses Management System is a web application developed using the Laravel framework to manage students, courses, training courses, enrollments, and certificates. The system provides two user roles (Administrator and Student) with different permissions using Role-Based Access Control (RBAC).

## Project Objectives

* Manage students.
* Manage courses.
* Create training courses.
* Register students in training courses.
* Generate PDF certificates.
* Apply authentication and authorization.

## Features

### Administrator

* Secure login.
* Manage students (CRUD).
* Manage courses (CRUD).
* Manage training courses.
* Register students in training courses.
* Remove students from training courses.
* Generate course certificates.

### Student

* Secure login.
* View available training courses.
* View registered courses.
* Download certificates.

## Technologies Used

* Laravel
* PHP
* MySQL
* Blade
* Bootstrap
* Eloquent ORM
* Middleware
* Authentication
* Authorization (RBAC)
* Form Request Validation
* DomPDF

## Database

The system contains the following tables:

* Users
* Students
* Countries
* Courses
* Training Courses
* Training Course Enrollments

Relationships are implemented using Primary Keys and Foreign Keys to ensure data integrity.

## System Architecture

The project follows the MVC architecture:

* Models: Handle database operations.
* Controllers: Process business logic.
* Views: Display the user interface.
* Routes: Handle incoming requests.

## Security

* Authentication using Laravel Auth.
* Authorization using RBAC.
* Middleware protection.
* CSRF Protection.
* Form Request Validation.
* Password Hashing.
* Session Management.

## Installation

```bash
git clone <repository-url>

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan serve
```

## User Roles

* Administrator
* Student

Each role has different permissions according to the assigned role.

## Project Structure

* app/
* routes/
* resources/views/
* database/
* public/

## Author

**Developers:**
- Shaima Khaled Mohammed
- Aisha Abdul Salam
- Madeline Hazaa
- Marwa Hassan

**Course:** Web Application Development

**Framework:** Laravel

**Year:** 2026
