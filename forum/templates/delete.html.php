<section class="narrow"><a class="back" href="question.php?id=<?=(int)$question['id']?>">← Back to question</a>
    <h1>Delete question</h1>
    <div class="panel"><h2><?=h($question['joketext'])?></h2>
        <p>Deleting this question also removes its answers. This action is permanent.</p>
        <form method="post" class="actions"><input type="hidden" name="token" value="<?=h($_SESSION['form_token'])?>">
            <button class="danger">Delete question</button><a href="question.php?id=<?=(int)$question['id']?>">Keep question</a>
        </form>
    </div>
</section>
