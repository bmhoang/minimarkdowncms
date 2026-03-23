<?php

require __DIR__ . '/../bootstrap.php';

autoRebuildIndex();

$query = trim($_GET['q'] ?? '');
$results = [];

if ($query !== '' && file_exists(DB_PATH)) {
    try {
        $engine = new SearchEngine(DB_PATH);
        $results = $engine->search($query);
    } catch (Throwable) {
        // search index may not be ready
    }
}

renderPage('search', ['query' => $query, 'results' => $results], 'Search Results');