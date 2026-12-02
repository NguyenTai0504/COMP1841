<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#153b37">
    <title><?=h($title)?> · Lab Exchange</title>
    <link rel="stylesheet" href="forum.css">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="topbar"><div class="wrap navline">
    <a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true">?</span>Lab Exchange</a>
    <nav aria-label="Main navigation">
        <a href="index.php" <?=$template === 'board' ? 'aria-current="page"' : ''?>>Question board</a>
        <a href="contact.php" <?=$template === 'contact' ? 'aria-current="page"' : ''?>>Contact</a>
        <a class="button bright" href="edit.php" <?=$template === 'editor' && $id === null ? 'aria-current="page"' : ''?>><span aria-hidden="true">+</span> Ask a question</a>
    </nav>
</div></header>
<main id="main" class="wrap" tabindex="-1">
    <?php if ($notice): ?><p class="notice" role="status"><?=h($notice)?></p><?php endif; ?>
    <?=$output?>
</main>
<footer class="wrap"><span>Lab Exchange</span><span>COMP1841 · Web Programming</span></footer>
</body>
</html>
