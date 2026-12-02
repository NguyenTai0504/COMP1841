<article class="narrow detail">
    <a class="back" href="index.php">← Question board</a>
    <div><a class="tag t<?=(int)$question['categoryid'] % 3?>" href="index.php?topic=<?=(int)$question['categoryid']?>"><?=h($question['categoryName'])?></a></div>
    <h1><?=h($question['joketext'])?></h1>
    <div class="meta"><span><?=h($question['name'])?></span><span aria-hidden="true">·</span>
        <time datetime="<?=h($question['jokedate'])?>"><?=h(date('j F Y', strtotime($question['jokedate'])))?></time></div>
    <p class="body-text"><?=h($question['body'])?></p>
    <?php if ($question['filename']): ?>
        <figure><img src="images/<?=rawurlencode($question['filename'])?>" alt="<?=h($question['alt'])?>">
            <figcaption><?=h($question['label'])?></figcaption></figure>
    <?php endif; ?>
    <div class="tools"><a href="edit.php?id=<?=(int)$question['id']?>">Edit question</a><a href="delete.php?id=<?=(int)$question['id']?>">Delete question</a></div>
</article>
<section class="narrow answers" id="answers"><h2><?=count($answers)?> <?=count($answers) === 1 ? 'answer' : 'answers'?></h2>
    <?php if (!$answers): ?><p>Be the first to answer this question.</p><?php endif; ?>
    <?php foreach ($answers as $answer): ?><article class="answer">
        <h3><?=h($answer['name'])?></h3>
        <time datetime="<?=h(str_replace(' ', 'T', $answer['created_at']))?>"><?=h(date('j M Y', strtotime($answer['created_at'])))?></time>
        <p class="body-text"><?=h($answer['body'])?></p>
    </article><?php endforeach; ?>
    <h2>Post an answer</h2>
    <?php require __DIR__ . '/errors.html.php'; ?>
    <form method="post" action="question.php?id=<?=(int)$question['id']?>#answers" class="panel form">
        <input type="hidden" name="token" value="<?=h($_SESSION['form_token'])?>">
        <label for="author">Author</label>
        <select name="author" id="author" required<?=fieldState($errors, 'author')?>>
            <option value="">Choose an author</option>
            <?php foreach ($authors as $a): ?><option value="<?=(int)$a['id']?>" <?=(int)$a['id'] === $authorId ? 'selected' : ''?>><?=h($a['name'])?></option><?php endforeach; ?>
        </select>
        <label for="body">Your answer</label>
        <textarea id="body" name="body" rows="4" maxlength="3000" required<?=fieldState($errors, 'body')?>><?=h($body)?></textarea>
        <div class="actions"><button>Post answer</button></div>
    </form>
</section>
