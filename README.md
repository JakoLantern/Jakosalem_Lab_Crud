# Jakosalem CRUD Activity

## Description
This is a modern, Bootstrap-styled PHP web application that implements CRUD (Create, Read, Update, Delete) operations for task management. It features user authentication with registration and login, ensuring that each student can only access and manage their own tasks. The app uses PDO for secure database interactions, follows MVC architecture, and includes responsive design with a teal-themed UI.

## Setup Instructions

### Prerequisites
- XAMPP (with Apache and MySQL enabled)
- PHP 7.4 or higher
- MySQL

### Installation
1. Download or clone this repository to your desired location (e.g., `D:\Your\Path\To\Jakosalem-CRUD Activity`).

2. Create a link in XAMPP's htdocs folder to point to your project directory. Open Command Prompt as Administrator and run:
   ```
   mklink /D "C:\xampp\htdocs\Jakosalem-Lab-Crud" "D:\Your\Path\To\Jakosalem-Lab-Crud"
   ```
   Replace `D:\Your\Path\To\Jakosalem-Lab-Crud` with your actual project path.

3. Start XAMPP and ensure Apache and MySQL are running.

4. Open your browser and go to: `http://localhost/Jakosalem-lab-crud/public/index.php`

5. The database will be set up automatically on first run. If needed, you can manually run the setup by accessing `http://localhost/Jakosalem-CRUD Activity/config/db_setup.php` in your browser.

## Note
- This does not utilize the frameworks or libraries for actual frontend development like Angular or React and for the purposes of this activity, simply uses PHP and vanilla HTML inside it along with Bootstrap as per this project's requirements. 

### Usage
- Register a new account or log in with existing credentials.
- Add, view, edit, and delete your tasks.
- All data is scoped to the logged-in student for security.

## Features
- Secure authentication (registration/login)
- Task CRUD operations
- Responsive Bootstrap UI
- PDO-prepared statements for SQL security
- MVC architecture

## Technologies Used
- PHP (PDO)
- MySQL
- Bootstrap 5
- HTML/CSS/JavaScript

## License
This project is for educational purposes.
