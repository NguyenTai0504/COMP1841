COMP1841 Web Programming 1 | Lab Exchange

1. Start Apache and MySQL in the XAMPP Control Panel.
2. On a clean installation, import ../database/comp1841_forum_export.sql using the main
   phpMyAdmin Import tab. The export creates and populates comp1841_forum.
   Skip import if this installation already has the forum database and demo records.
3. Copy only the forum/ folder into XAMPP htdocs. Keep the exported SQL outside htdocs.
4. Open http://localhost/forum/ in a browser. The coursework demo uses sample authors.

The application uses PHP 8 with pdo_mysql and mbstring. It defaults to the local
XAMPP database at 127.0.0.1:3306, user root with an empty password.
Set COMP1841_FORUM_DSN, COMP1841_DB_USER and COMP1841_DB_PASSWORD in the
PHP environment if your database settings differ.

The Contact form defaults to a local demo mailbox. It saves emails as .eml files
in comp1841-local-mail under the PHP temp directory, outside the document root.
Set COMP1841_OUTBOX to use a different writable folder outside the document root.
To use an actual email transport, configure PHP mail and set COMP1841_MAIL_MODE=mail,
COMP1841_ADMIN_EMAIL and COMP1841_FROM_EMAIL. The existing coursework launcher
uses the XAMPP capture transport when the site is opened through Start-CW.cmd.
