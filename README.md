# Exam Hall Management System

## Overview

The **Exam Hall Management System** is a web-based application designed to efficiently manage seating arrangements for exams in educational institutions. It automates the process of allocating exam halls and seats to students, ensuring optimal utilization of resources while maintaining organized exam administration.

## Features

### Admin Functionalities
- **Class Management**: Add, view, and manage classes across different departments, years, and divisions
- **Student Management**: Add, view, and delete student records with their roll numbers and contact information
- **Room Management**: Manage exam halls/rooms with capacity and floor information
- **Seating Allotment**: Create and manage exam seating arrangements by assigning batches of students to specific rooms
  - Define roll number ranges for each batch
  - Assign exam dates and times
  - View, update, and delete allotments

### Student Functionalities
- **Secure Login**: Students can log in with their credentials
- **View Seating Allotment**: Students can view their assigned exam room, floor, seat number, exam date, and time
- **Personal Dashboard**: Display student information including name, class, year, department, division, and roll number

## Technologies Used

- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS, Bootstrap
- **Server**: Apache/PHP Server

## Requirements

- PHP 7.4 or higher
- MySQL Server (5.7 or higher / MariaDB 10.4 or higher)
- Apache/PHP enabled web server
- Web browser (Chrome, Firefox, Safari, Edge)

## Installation & Setup

### 1. Clone the Repository
```bash
git clone https://github.com/balamahi077/ExamHallManagement.git
cd ExamHallManagement
```

### 2. Database Setup

1. Open your MySQL/phpMyAdmin interface
2. Create a new database named `seating`:
   ```sql
   CREATE DATABASE seating;
   ```
3. Import the SQL file to set up tables:
   ```bash
   mysql -u root -p seating < seating.sql
   ```
   Or use phpMyAdmin to import `seating.sql`

### 3. Configure Database Connection

Edit `db.php` and update the connection parameters if needed:
```php
$conn = mysqli_connect("localhost:3306","root","","seating");
```
- Change `root` to your MySQL username
- Update the password if required
- Ensure the database name is `seating`

### 4. Deploy Files

- Place the project files in your web server root directory:
  - For XAMPP: `C:\xampp\htdocs\`
  - For WAMP: `C:\wamp\www\`
  - For other servers: appropriate www or public_html directory

### 5. Start Services

- Start Apache and MySQL services
- Access the application at: `http://localhost/Exam-hall-management/`

## Default Credentials

### Admin Login
Navigate to: `http://localhost/Exam-hall-management/`

Available admin accounts (from database):
- **Username**: `Admin1002` | **Password**: `root12`


### Student Login
Navigate to: `http://localhost/Exam-hall-management/login_student.php`

Sample student credentials:
- **Name**: `John` | **Password**: `john44`


## Project Structure

```
Exam-hall-management/
├── admin/                      # Admin dashboard and management files
│   ├── dashboard.php           # Main admin dashboard
│   ├── add_class.php          # Add/manage classes
│   ├── add_student.php        # Add/manage students
│   ├── add_room.php           # Add/manage exam rooms
│   ├── addallot.php           # Create seating allotments
│   ├── display_allotment.php  # View allotments
│   ├── view_class.php         # View class details
│   ├── common.css             # Admin styling
│   ├── footer.php             # Footer component
│   └── [other admin files]
├── students/                   # Student interface files
│   └── dashboard.php          # Student dashboard - view seating allotment
├── db.php                     # Database connection file
├── index.php                  # Admin login page
├── login_student.php          # Student login page
├── logout.php                 # Logout functionality
├── link.php                   # Link/header includes
├── seating.sql                # Database schema and initial data
├── README.md                  # This file
└── Implementation screenshots/ # Project screenshots
```

## Database Schema

### Key Tables

1. **admin**: Stores admin credentials
   - adminid, name, email, password

2. **students**: Stores student information and authentication
   - student_id, name, email, password, class, rollno

3. **class**: Stores class information
   - class_id, year, dept, division

4. **room**: Stores exam room details
   - rid, room_no, floor, capacity

5. **batch**: Stores seating allotments
   - batch_id, class_id, room_id, startno, endno, date, total

6. **table_name**: Stores exam details (exam_name, stime, etime, exam_date, rs_no)

## Usage Guide

### For Administrators

1. **Login** to the admin panel using credentials
2. **Add Classes**: Manage academic classes by year, department, and division
3. **Add Students**: Register students with roll numbers and credentials
4. **Add Rooms**: Create exam halls with room number, floor, and capacity
5. **Create Allotments**: Allocate student batches to rooms
   - Specify the starting and ending roll numbers
   - Assign exam dates and times
6. **Manage Allotments**: View, edit, or delete existing seating arrangements

### For Students

1. **Login** using your name and password
2. **View Dashboard**: See your personal information and class details
3. **Check Seating Allotment**: Find your assigned exam room, seat number, date, and time

## Security Notes

⚠️ **Important**: This application contains basic input validation. For production use:
- Implement stronger password hashing (bcrypt/argon2)
- Add CSRF token protection
- Use prepared statements to prevent SQL injection
- Implement rate limiting
- Use HTTPS/SSL
- Add comprehensive error handling
- Implement proper access controls

## Important Files Reference

- **Admin Dashboard**: admin/dashboard.php
- **Student Dashboard**: students/dashboard.php
- **Database Connection**: db.php
- **Database Schema**: seating.sql

## Implementation Screenshots

The project includes 20+ screenshots demonstrating:
- Admin login and dashboard
- Class management (add, view, delete)
- Student management (add, view, delete)
- Room management
- Seating allotment creation and management
- Student login and dashboard
- Error messages and confirmations

See the `Implementation screenshots/` folder for visual reference.

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check credentials in `db.php`
- Ensure database `seating` exists

### Login Issues
- Verify credentials match those in the database
- Check for typos in username/password
- Review error messages for specific issues

### Seating Not Displaying
- Verify student roll number is within allotted range
- Check that allotment date is set correctly
- Ensure all required exam details are entered

## Future Enhancements

- PDF report generation for allotments
- Email notifications to students
- Advanced search and filtering
- Role-based access control (RBAC)
- Bulk import of students from CSV
- Real-time seat availability dashboard
- Mobile app integration

## Contact & Support

For issues, questions, or contributions, please refer to the project repository.

## License

This project is part of a mini-project for academic purposes.

---

**Last Updated**: February 2026
**Version**: 1.0