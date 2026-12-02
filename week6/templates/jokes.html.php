<h2>Jokes list</h2>
<?php foreach ($jokes as $joke): ?>
<blockquote>
    <p><?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?></p>
    <p>By <a href="mailto:<?=htmlspecialchars($joke['email'], ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($joke['name'], ENT_QUOTES, 'UTF-8')?></a></p>
    <a href="editjoke.php?id=<?=(int)$joke['id']?>">Edit</a>
    <form action="deletejoke.php" method="post">
        <input type="hidden" name="id" value="<?=(int)$joke['id']?>">
        <input type="submit" value="Delete">
    </form>
</blockquote>
<?php endforeach; ?>
