WEB DEVELOPMENT LAB 5a AND LAB 5b - STARTER SOLUTION
=====================================================

REQUIREMENTS
- XAMPP with Apache and MySQL
- A web browser
- A GitHub account for submission

LAB 5a
1. Copy the lab_5a folder into C:\xampp\htdocs\
2. Edit lab5a_q1.php and replace the year of study and address placeholders.
   The name, matric number and course are prefilled using details previously supplied.
3. Start Apache in XAMPP.
4. Open:
   http://localhost/lab_5a/lab5a_q1.php
   http://localhost/lab_5a/lab5a_q2.php
   http://localhost/lab_5a/lab5a_q3.php
5. Capture screenshots of all three outputs for your report.

LAB 5b
1. Copy the lab_5b folder into C:\xampp\htdocs\
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin: http://localhost/phpmyadmin
4. Import database.sql, or create database Lab_5b and run its SQL statements.
5. Check db.php. The default XAMPP MySQL username is often root and password blank.
   Change these values if your local setup is different.
6. Open http://localhost/lab_5b/register.php
7. Register several test users (for example matric A100, A101, A103 and role student).
   Register a lecturer account too if desired.
8. Open http://localhost/lab_5b/login.php and log in using a registered matric and password.
9. The users page lists matric, name and role (shown as Level), with Update and Delete links.
10. Capture screenshots: registration, successful login/user list, failed login message,
    update form, and user list after update/delete.

IMPORTANT
- The database stores password hashes, not plain-text passwords.
- Register page is accessible without login. All management pages require a session.
- For a real deployment, deletion should use POST plus CSRF protection. This is a
  classroom exercise implementation; do not deploy it publicly as-is.
- Never upload real passwords or private information to GitHub.

GITHUB
1. Create a new GitHub repository.
2. In PowerShell, change directory to the folder containing lab_5a and lab_5b.
3. Run:
   git init
   git add .
   git commit -m "Complete PHP Web Development Lab 5"
   git branch -M main
   git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPOSITORY.git
   git push -u origin main
4. Replace the example remote URL with your actual repository URL.
5. Put that repository URL in your PDF report.

SUBMISSION
Create a Word/PDF report containing your name, matric number, each question's code,
screenshots of the browser output, and your GitHub repository link. The lab sheets ask
for screenshots and repository link; the code itself should also be pushed to GitHub.
