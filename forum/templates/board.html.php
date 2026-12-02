<?php
$boardUrl = static function (?int $topic, bool $open): string {
    $params = [];
    if ($topic) { $params['topic'] = $topic; }
    if ($open) { $params['unanswered'] = '1'; }
    return 'index.php' . ($params ? '?' . http_build_query($params) : '');
};
?>
<div class="mast">
    <p class="eyebrow">Student Q&amp;A</p>
    <h1>Question board<span class="dot" aria-hidden="true">.</span></h1>
    <p>Ask for help with a lab, share what worked, or find a question you can answer.</p>
</div>
<div class="board-grid">
    <aside class="topics"><h2>Topics</h2>
        <nav aria-label="Filter by topic">
            <a href="<?=h($boardUrl(null, $unanswered))?>" <?=$categoryId === null ? 'aria-current="true"' : ''?>><span class="topic-dot all" aria-hidden="true"></span>All topics</a>
            <?php foreach ($categories as $category): ?>
                <a href="<?=h($boardUrl((int)$category['id'], $unanswered))?>" <?=(int)$category['id'] === $categoryId ? 'aria-current="true"' : ''?>>
                    <span class="topic-dot t<?=(int)$category['id'] % 3?>" aria-hidden="true"></span><?=h($category['categoryName'])?>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>
    <section aria-label="Questions">
        <div class="feed-head"><nav aria-label="Filter by answer status">
            <a href="<?=h($boardUrl($categoryId, false))?>" <?=!$unanswered ? 'aria-current="true"' : ''?>>Latest</a>
            <a href="<?=h($boardUrl($categoryId, true))?>" <?=$unanswered ? 'aria-current="true"' : ''?>>Unanswered</a>
        </nav><span><?=count($questions)?> <?=$categoryId || $unanswered ? 'of ' . (int)$total . ' ' : ''?><?=(int)$total === 1 ? 'question' : 'questions'?></span></div>
        <?php if (!$questions): ?>
            <div class="empty"><h2>No questions here yet</h2><p>Ask the first question or browse the other topics.</p>
            <a href="index.php">Show all questions</a></div>
        <?php endif; ?>
        <?php foreach ($questions as $q): $count = (int)$q['answer_count']; ?>
            <article class="question-card">
                <div><span class="tag t<?=(int)$q['categoryid'] % 3?>"><?=h($q['categoryName'])?></span></div>
                <h2><a href="question.php?id=<?=(int)$q['id']?>"><?=h($q['joketext'])?></a></h2>
                <?php if (!empty($q['body'])): ?><p class="excerpt"><?=h(mb_strimwidth($q['body'], 0, 180, '…', 'UTF-8'))?></p><?php endif; ?>
                <div class="meta"><span><?=h($q['name'])?></span><span aria-hidden="true">·</span>
                    <time datetime="<?=h($q['jokedate'])?>"><?=h(date('j M Y', strtotime($q['jokedate'])))?></time>
                    <span class="replies <?=$count === 0 ? 'none' : ''?>"><?=$count?> <?=$count === 1 ? 'answer' : 'answers'?></span>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</div>
