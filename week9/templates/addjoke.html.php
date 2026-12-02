<h2>Add a new joke</h2>
<?php if (!empty($error)): ?><p role="alert"><?=$error?></p><?php endif; ?>
<form method="post">
    <label for="joketext">Type your joke here</label>
    <textarea id="joketext" name="joketext" rows="3" cols="40" required><?=htmlspecialchars($text, ENT_QUOTES, 'UTF-8')?></textarea>
    <label for="authors">Author</label>
    <select id="authors" name="authors" required>
        <option value="">Select an author</option>
        <?php foreach ($authors as $author): ?>
        <option value="<?=(int)$author['id']?>" <?=(int)$author['id'] === $authorId ? 'selected' : ''?>><?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach; ?>
    </select>
    <label for="categories">Category</label>
    <select id="categories" name="categories" required>
        <option value="">Select a category</option>
        <?php foreach ($categories as $category): ?>
        <option value="<?=(int)$category['id']?>" <?=(int)$category['id'] === $categoryId ? 'selected' : ''?>><?=htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach; ?>
    </select>
    <input type="submit" value="Add">
</form>
