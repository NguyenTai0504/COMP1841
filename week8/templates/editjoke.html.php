<h2>Edit joke</h2>
<?php if (!empty($error)): ?><p role="alert"><?=$error?></p><?php endif; ?>
<form method="post">
    <input type="hidden" name="jokeid" value="<?=(int)$joke['id']?>">
    <label for="joketext">Joke text</label>
    <textarea id="joketext" name="joketext" rows="3" cols="40" required><?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?></textarea>
    <input type="submit" value="Save">
</form>
