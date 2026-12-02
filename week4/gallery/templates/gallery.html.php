<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Jokes with dates and images</title></head>
<body><main>
<h1>Jokes with dates and images</h1>
<?php if (isset($error)): ?><p role="alert"><?=$error?></p><?php else: ?>
<table><caption>Jokes from the Week 4 database</caption>
<thead><tr><th scope="col">Joke</th><th scope="col">Date</th><th scope="col">Illustration</th></tr></thead>
<tbody>
<?php foreach ($jokes as $joke): ?>
<tr><td><?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?></td>
<td><time datetime="<?=htmlspecialchars($joke['jokedate'], ENT_QUOTES, 'UTF-8')?>"><?=date('D d M Y', strtotime($joke['jokedate']))?></time></td>
<td><?php if (in_array($joke['image'], ['chicken.png', 'knocker.png'], true)): ?>
    <img height="80" src="images/<?=rawurlencode($joke['image'])?>" alt="<?=$joke['image'] === 'chicken.png' ? 'Chicken' : 'Door knocker'?>">
<?php endif; ?></td></tr>
<?php endforeach; ?>
</tbody></table><?php endif; ?></main></body></html>
