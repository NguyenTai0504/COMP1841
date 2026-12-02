<?php

##REUSABLE QUERY FUNCTION##

function query($pdo, $sql, $parameters = []) {
	$query = $pdo->prepare($sql);
	$query->execute($parameters);
	return $query;
}

##JOKE FUNCTIONS##

function getJoke($pdo, $id) {
	$parameters = [':id' => $id];
	$query = query($pdo, 'SELECT * FROM joke WHERE id = :id', $parameters);
	return $query->fetch();
}

function totalJokes($pdo) {
	$query = query($pdo, 'SELECT COUNT(*) FROM joke');
	return (int)$query->fetchColumn();
}

function allJokes($pdo, $categoryId = null, $unanswered = false) {
	// Extend the Week 9 joins with the details and answer counts for each question.
	$sql = 'SELECT joke.id, joketext, jokedate, name, email, categoryName, joke.categoryid,
		d.body, COALESCE(replies.total, 0) AS answer_count
		FROM joke
		INNER JOIN author ON joke.authorid = author.id
		INNER JOIN category ON joke.categoryid = category.id
		LEFT JOIN question_detail d ON d.jokeid = joke.id
		LEFT JOIN (SELECT jokeid, COUNT(*) AS total FROM answer GROUP BY jokeid) replies
			ON replies.jokeid = joke.id';
	$conditions = [];
	$parameters = [];
	if ($categoryId !== null) {
		$conditions[] = 'joke.categoryid = :category';
		$parameters['category'] = $categoryId;
	}
	if ($unanswered) {
		$conditions[] = 'replies.total IS NULL';
	}
	if ($conditions) {
		$sql .= ' WHERE ' . implode(' AND ', $conditions);
	}
	$jokes = query($pdo, $sql . ' ORDER BY jokedate DESC, joke.id DESC', $parameters);
	return $jokes->fetchAll();
}

function insertJoke($pdo, $joketext, $authorid, $categoryid) {
	$query = 'INSERT INTO joke (joketext, jokedate, authorid, categoryid)
	VALUES (:joketext, CURDATE(), :authorid, :categoryid)';
	$parameters = [':joketext' => $joketext, ':authorid' => $authorid, ':categoryid' => $categoryid];
	query($pdo, $query, $parameters);
}

function updateJoke($pdo, $jokeId, $joketext) {
	$query = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
	$parameters = [':joketext' => $joketext, ':id' => $jokeId];
	query($pdo, $query, $parameters);
}

function deleteJoke($pdo, $id) {
	$parameters = [':id' => $id];
	query($pdo, 'DELETE FROM joke WHERE id = :id', $parameters);
}

##AUTHOR FUNCTIONS##

function allAuthors($pdo) {
	$authors = query($pdo, 'SELECT * FROM author');
	return $authors->fetchAll();
}

##CATEGORY FUNCTIONS##

function allCategories($pdo) {
	$categories = query($pdo, 'SELECT * FROM category');
	return $categories->fetchAll();
}
