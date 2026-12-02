COMP1841 Web Programming 1 | Week 8

1. Start Apache and MySQL in the XAMPP Control Panel.
2. On a clean installation, import ../database/week8.sql from the main phpMyAdmin Import tab.
   The script uses the database comp1841_w8. Skip import if the lab database is already set up.
3. Copy only the week8/ folder into XAMPP htdocs. Keep the SQL file outside htdocs.
4. Open the lab pages in your browser.
   http://localhost/week8/
   http://localhost/week8/jokes.php
   http://localhost/week8/addjoke.php

The PDO examples use the local XAMPP default of 127.0.0.1:3306, root, and an empty
password. Update the database connection settings in the PHP files if yours differ.
