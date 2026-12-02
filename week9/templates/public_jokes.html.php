<h2>Jokes list</h2>
<p><?=(int)$totalJokes?> jokes in the database.</p>
<?php foreach ($jokes as $joke): ?>
<blockquote>
    <p><?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?></p>
    <p>By <a href="mailto:<?=htmlspecialchars($joke['email'], ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($joke['name'], ENT_QUOTES, 'UTF-8')?></a></p>
    <p>Category: <?=htmlspecialchars($joke['categoryName'], ENT_QUOTES, 'UTF-8')?></p>
</blockquote>
<?php endforeach; ?>
