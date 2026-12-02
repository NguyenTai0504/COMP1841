<?php if ($errors): ?>
<div class="errors" role="alert"><strong>Check the highlighted fields</strong>
    <ul><?php foreach ($errors as $key => $reason): ?>
        <li id="error-<?=h($key)?>"><a href="#<?=h($key)?>"><?=h($reason)?></a></li>
    <?php endforeach; ?></ul>
</div>
<?php endif; ?>
