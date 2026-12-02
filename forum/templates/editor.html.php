<section class="narrow">
    <a class="back" href="<?=$id ? 'question.php?id=' . (int)$id : 'index.php'?>">← <?=$id ? 'Back to question' : 'Question board'?></a>
    <h1><?=h($title)?></h1>
    <?php require __DIR__ . '/errors.html.php'; ?>
    <form method="post" class="panel form">
        <input type="hidden" name="token" value="<?=h($_SESSION['form_token'])?>">
        <label for="title">Question title</label>
        <input id="title" name="title" maxlength="160" required value="<?=h($form['title'])?>"<?=fieldState($errors, 'title')?>>
        <label for="body">Details</label>
        <textarea id="body" name="body" rows="5" required maxlength="3000"<?=fieldState($errors, 'body')?>><?=h($form['body'])?></textarea>
        <div class="pair"><div><label for="author">Author</label>
            <select id="author" name="author" required<?=fieldState($errors, 'author')?>>
                <option value="">Choose an author</option>
                <?php foreach ($authors as $a): ?><option value="<?=(int)$a['id']?>" <?=(int)$a['id'] === (int)$form['author'] ? 'selected' : ''?>><?=h($a['name'])?></option><?php endforeach; ?>
            </select></div>
        <div><label for="topic">Topic</label>
            <select id="topic" name="topic" required<?=fieldState($errors, 'topic')?>>
                <option value="">Choose a topic</option>
                <?php foreach ($categories as $c): ?><option value="<?=(int)$c['id']?>" <?=(int)$c['id'] === (int)$form['topic'] ? 'selected' : ''?>><?=h($c['categoryName'])?></option><?php endforeach; ?>
            </select></div></div>
        <label for="image">Lab screenshot <span>(optional)</span></label>
        <select id="image" name="image"<?=fieldState($errors, 'image')?>>
            <option value="">No image</option>
            <?php foreach ($images as $i): ?><option value="<?=(int)$i['id']?>" <?=(int)$i['id'] === (int)$form['image'] ? 'selected' : ''?>><?=h($i['label'])?></option><?php endforeach; ?>
        </select>
        <div class="actions"><button><?=$id ? 'Save changes' : 'Publish question'?></button><a href="<?=$id ? 'question.php?id=' . (int)$id : 'index.php'?>">Cancel</a></div>
    </form>
</section>
