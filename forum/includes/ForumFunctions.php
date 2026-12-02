<?php
// Forum additions to the class function library. The joke row still owns the entry ID.
function questionDetails(PDO $pdo, int $id) {
    return query($pdo, 'SELECT j.id, j.joketext, j.jokedate, j.authorid, j.categoryid,
        a.name, c.categoryName, d.body, d.image_id, i.filename, i.alt, i.label
        FROM joke j JOIN author a ON a.id = j.authorid JOIN category c ON c.id = j.categoryid
        LEFT JOIN question_detail d ON d.jokeid = j.id
        LEFT JOIN forum_image i ON i.id = d.image_id WHERE j.id = :id', ['id' => $id])->fetch();
}

function questionAnswers(PDO $pdo, int $id): array {
    return query($pdo, 'SELECT a.body, a.created_at, u.name FROM answer a
        JOIN author u ON u.id = a.authorid WHERE a.jokeid = :id ORDER BY a.created_at, a.id',
        ['id' => $id])->fetchAll();
}

function saveQuestion(PDO $pdo, ?int $id, array $form): ?int {
    $pdo->beginTransaction();
    try {
        if ($id === null) {
            insertJoke($pdo, $form['title'], $form['author'], $form['topic']);
            $id = (int)$pdo->lastInsertId();
        } else {
            if (!query($pdo, 'SELECT id FROM joke WHERE id = :id FOR UPDATE', ['id' => $id])->fetchColumn()) {
                $pdo->rollBack();
                return null;
            }
            updateJoke($pdo, $id, $form['title']);
            query($pdo, 'UPDATE joke SET authorid = :author, categoryid = :topic WHERE id = :id',
                ['author' => $form['author'], 'topic' => $form['topic'], 'id' => $id]);
        }
        // Also works for a lab entry that has never had a question_detail row.
        query($pdo, 'INSERT INTO question_detail (jokeid, body, image_id) VALUES (:id, :body, :image)
            ON DUPLICATE KEY UPDATE body = VALUES(body), image_id = VALUES(image_id)',
            ['id' => $id, 'body' => $form['body'], 'image' => $form['image']]);
        $pdo->commit();
        return $id;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
