LAB 5b - PHP CRUD FORM

REQUIREMENTS
- XAMPP with Apache and MySQL
- PHP with PDO MySQL enabled

INSTALLATION
1. Copy the lab5b_crud_project folder into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin
4. Select the SQL tab and import/execute database.sql.
5. If your MySQL username/password differs from the XAMPP default,
   edit db.php.
6. Open http://localhost/lab5b_crud_project/register.php
7. Register a user, then log in at login.php.
8. The protected user list is index.php.

FILES
- database.sql : creates Lab_5b and users table
- db.php       : PDO database connection
- register.php : registration form and INSERT
- login.php    : login authentication
- auth.php     : session protection for private pages
- index.php    : display users (READ)
- edit.php     : update a user (UPDATE)
- delete.php   : delete a user (DELETE)
- logout.php   : end the login session
- style.css    : page styling

IMPORTANT NOTES
- Passwords are stored using password_hash() and checked using password_verify().
- The database column is named role, while the table heading displays Level,
  matching the PDF's Figure 4 and Figure 7.
- The registration form includes student and lecturer choices to match Figure 3.
  In a real deployed system, users should not be allowed to choose privileged roles.
- Login and registration must remain accessible before authentication.
  The session guard protects the private user list, edit and delete pages.
- The optional sample lecturer row in database.sql has a legacy example hash.
  For reliable testing, register your own account through register.php.
