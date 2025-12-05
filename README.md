#Student Attendance Management System

A lightweight and modular PHP + MySQL web application designed to manage student attendance, class schedules, faculty, subjects, and reporting. This project is suitable for small institutions, colleges, schools, or training centers that need a simple and centralized attendance system.

This system offers role-based access (Admin, Faculty, Student) and provides tools to record, manage, and generate attendance reports.


Tech Stack
Layer	Technology
Backend	PHP (Procedural)
Database	MySQL / MariaDB
Frontend	HTML5, CSS3, Bootstrap
Interactions	jQuery, AJAX
Server	Apache2 (LAMP/XAMPP)


student_attendance/
│
├── assets/
│   ├── css/                # Stylesheets
│   ├── js/                 # JavaScript files
│   ├── vendor/             # Libraries (Bootstrap, jQuery, DataTables)
│   └── uploads/            # Uploaded images
│
├── database/
│   └── student_attendance_db.sql  # Database schema and seed data
│
├── login.php               # Login screen
├── home.php                # Dashboard after login
├── header.php              # Shared header
├── navbar.php              # Sidebar navigation
├── topbar.php              # Top navigation bar
│
├── manage_student.php      # CRUD: Students
├── manage_faculty.php      # CRUD: Faculty
├── manage_user.php         # CRUD: System Users
├── manage_class_subject.php# Assign subjects to class
├── students.php            # Student listing
├── faculty.php             # Faculty listing
├── attendance_record.php   # Attendance capture
├── attendance_report.php   # Attendance reporting
├── subjects.php            # Subjects listing
├── courses.php             # Course listing
├── class.php               # Class listing
│
├── db_connect.php          # MySQL connection file
├── ajax.php                # Server-side AJAX handlers
└── index.php               # App entry point


Installation Guide

git clone https://github.com/midhun_walker/student_attendance.git
cd student_attendance

sudo cp -r student_attendance /var/www/html/
sudo mysql
CREATE DATABASE student_attendance;
EXIT;
mysql -u {db_user} -p student_attendance < database/student_attendance_db.sql

Configure database connection

Edit:
db_connect.php


Set your DB username/password:
$conn = new mysqli("localhost", "db_user", "db_password", "student_attendance");

 Access the system
http://localhost/student_attendance/login.php

