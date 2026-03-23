<?php

declare(strict_types=1);

class IndexBuilder
{
    private PDO $db;
    private ContentLoader $contentLoader;
    private MarkdownParser $parser;

    public function __construct(string $dbPath, ContentLoader $contentLoader, MarkdownParser $parser)
    {
        $this->contentLoader = $contentLoader;
        $this->parser = $parser;

        $dir = dirname($dbPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $this->db = new PDO('sqlite:' . $dbPath);
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function build(): int
    {
        $this->createTable();
        $items = $this->contentLoader->loadAll();
        $count = 0;

        $this->db->beginTransaction();
        try {
            foreach ($items as $item) {
                $this->indexItem($item);
                $count++;
            }
            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }

        return $count;
    }

    private function createTable(): void
    {
        $this->db->exec('DROP TABLE IF EXISTS pages');
        $this->db->exec(
            'CREATE VIRTUAL TABLE pages USING fts5(
                title,
                content,
                tags,
                category,
                slug UNINDEXED,
                path UNINDEXED,
                has_password UNINDEXED,
                tokenize = unicode61
            )'
        );
    }

    private function indexItem(array $item): void
    {
        $plainText = $this->parser->stripToPlainText($item['body']);
        $normalizedContent = SearchEngine::normalizeVietnamese($plainText);
        $normalizedTitle = SearchEngine::normalizeVietnamese($item['title']);

        $tags = is_array($item['tags']) ? implode(' ', $item['tags']) : (string)$item['tags'];
        $normalizedTags = SearchEngine::normalizeVietnamese($tags);
        $normalizedCategory = SearchEngine::normalizeVietnamese($item['category']);

        $stmt = $this->db->prepare(
            'INSERT INTO pages (title, content, tags, category, slug, path, has_password)
             VALUES (:title, :content, :tags, :category, :slug, :path, :has_password)'
        );
        $stmt->execute([
            ':title'    => $normalizedTitle,
            ':content'  => $normalizedContent,
            ':tags'     => $normalizedTags,
            ':category' => $normalizedCategory,
            ':slug'     => $item['slug'],
            ':path'     => $item['path'],
            ':has_password' => !empty($item['password']) ? 1 : 0,
        ]);
    }
}