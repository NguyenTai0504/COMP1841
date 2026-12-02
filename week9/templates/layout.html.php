<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=htmlspecialchars($title, ENT_QUOTES, 'UTF-8')?></title>
    <link rel="stylesheet" href="jokes.css">
</head>
<body>
<header><h1>Internet Joke Database</h1></header>
<nav aria-label="Main"><ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="jokes.php">Jokes list</a></li>
    <li><a href="contact.php">Contact us</a></li>
    <li><a href="admin/jokes.php">Admin</a></li>
</ul></nav>
<main><?=$output?></main>
<footer>Internet Joke Database · COMP1841</footer>
</body>
</html>
