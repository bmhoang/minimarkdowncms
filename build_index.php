<?php

require __DIR__ . '/bootstrap.php';

echo "Building search index...\n";

$contentLoader = new ContentLoader(CONTENT_DIR);
$parser = new MarkdownParser();
$builder = new IndexBuilder(DB_PATH, $contentLoader, $parser);

$count = $builder->build();

echo "Indexed $count documents.\n";
echo "Database: " . DB_PATH . "\n";
echo "Done.\n";