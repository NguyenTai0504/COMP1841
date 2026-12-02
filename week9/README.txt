COMP1841 Web Programming 1 | Week 9

1. Start Apache and MySQL in the XAMPP Control Panel.
2. On a clean installation, import ../database/week9.sql from the main phpMyAdmin Import tab.
   The script uses the database comp1841_w9. Skip import if the lab database is already set up.
3. Copy only the week9/ folder into XAMPP htdocs. Keep the SQL file outside htdocs.
4. Open the lab pages in your browser.
   http://localhost/week9/
   http://localhost/week9/jokes.php
   http://localhost/week9/admin/jokes.php
   http://localhost/week9/contact.php

The PDO examples use the local XAMPP default of 127.0.0.1:3306, root, and an empty
password. Update the database connection settings in the PHP files if yours differ.

Contact defaults to writing .eml files into the local PHP temp directory's
comp1841-local-mail folder. For live delivery, configure the PHP mail transport
and set COMP1841_MAIL_MODE=mail, COMP1841_ADMIN_EMAIL and COMP1841_FROM_EMAIL.
