<h2>Add a new joke</h2>
<?php if (!empty($error)): ?><p role="alert"><?=$error?></p><?php endif; ?>
<form method="post">
    <label for="joketext">Type your joke here</label>
    <textarea id="joketext" name="joketext" rows="3" cols="40" required><?=htmlspecialchars($text, ENT_QUOTES, 'UTF-8')?></textarea>
    <input type="submit" value="Add">
</form>
