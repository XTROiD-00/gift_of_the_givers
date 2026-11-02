GIFT OF THE GIVERS - PHP + MYSQL VERSION

1. Database
   Import your supplied gift_of_the_givers SQL dump into MySQL/phpMyAdmin.
   The project expects:
     Host: 127.0.0.1
     Port: 3308
     Database: gift_of_the_givers
     Username: root
     Password: blank

   If your MySQL username/password differs, edit db.php.

2. Run the project
   Put the gift_of_the_givers folder inside your XAMPP htdocs folder, or another PHP web-server directory.
   Make sure Apache and MySQL are running.
   Open:
     http://localhost/gift_of_the_givers/login.php

3. Admin login
   On first run, db.php automatically creates a users table because the supplied database dump did not contain one.
   Default local login:
     Username: admin
     Password: admin123
   Change this password/account before using the system beyond local development.

4. What was changed
   - Converted index.html -> index.php.
   - Converted public.html -> public.php.
   - Removed the hard-coded mock records from both pages.
   - Dashboard data now loads from incidents, reliefcentres, resources, volunteers and volunteer_assignments.
   - Added PHP/PDO MySQL connection in db.php.
   - Added session-protected admin login/logout.
   - Added public volunteer registration that inserts into volunteers.
   - Added a README with setup details.

5. Important schema note
   Your supplied reliefcentres table has no InUse column, so the public page displays centre capacity rather than the mock "capacity in use" value from the original design.
