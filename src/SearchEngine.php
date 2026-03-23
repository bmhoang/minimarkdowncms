<?php

declare(strict_types=1);

class SearchEngine
{
    private PDO $db;

    public function __construct(string $dbPath)
    {
        $this->db = new PDO('sqlite:' . $dbPath);
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function search(string $query, int $limit = 20): array
    {
        $normalized = self::normalizeVietnamese($query);
        $normalized = $this->sanitizeQuery($normalized);

        if ($normalized === '') {
            return [];
        }

        $stmt = $this->db->prepare(
            'SELECT title, slug,
                    snippet(pages, 1, \'<mark>\', \'</mark>\', \'...\', 32) AS snippet,
                    category, tags, has_password
             FROM pages
             WHERE pages MATCH :query
             ORDER BY rank
             LIMIT :limit'
        );
        $stmt->bindValue(':query', $normalized);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchByTag(string $tag, int $limit = 50): array
    {
        $normalized = self::normalizeVietnamese($tag);
        $normalized = $this->sanitizeQuery($normalized);

        if ($normalized === '') {
            return [];
        }

        $stmt = $this->db->prepare(
            'SELECT title, slug, category, tags
             FROM pages
             WHERE tags MATCH :tag
             ORDER BY rank
             LIMIT :limit'
        );
        $stmt->bindValue(':tag', $normalized);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchByCategory(string $category, int $limit = 50): array
    {
        $normalized = self::normalizeVietnamese($category);
        $normalized = $this->sanitizeQuery($normalized);

        if ($normalized === '') {
            return [];
        }

        $stmt = $this->db->prepare(
            'SELECT title, slug, category, tags
             FROM pages
             WHERE category MATCH :category
             ORDER BY rank
             LIMIT :limit'
        );
        $stmt->bindValue(':category', $normalized);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function sanitizeQuery(string $query): string
    {
        $query = preg_replace('/[^\p{L}\p{N}\s\-_]/u', '', $query);
        return trim($query);
    }

    public static function normalizeVietnamese(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');

        $map = [
            "\xC3\xA1" => 'a', "\xC3\xA0" => 'a', "\xE1\xBA\xA3" => 'a',
            "\xC3\xA3" => 'a', "\xE1\xBA\xA1" => 'a',
            "\xC4\x83" => 'a', "\xE1\xBA\xAF" => 'a', "\xE1\xBA\xB1" => 'a',
            "\xE1\xBA\xB3" => 'a', "\xE1\xBA\xB5" => 'a', "\xE1\xBA\xB7" => 'a',
            "\xC3\xA2" => 'a', "\xE1\xBA\xA5" => 'a', "\xE1\xBA\xA7" => 'a',
            "\xE1\xBA\xA9" => 'a', "\xE1\xBA\xAB" => 'a', "\xE1\xBA\xAD" => 'a',
            "\xC3\xA9" => 'e', "\xC3\xA8" => 'e', "\xE1\xBA\xBB" => 'e',
            "\xE1\xBA\xBD" => 'e', "\xE1\xBA\xB9" => 'e',
            "\xC3\xAA" => 'e', "\xE1\xBA\xBF" => 'e', "\xE1\xBB\x81" => 'e',
            "\xE1\xBB\x83" => 'e', "\xE1\xBB\x85" => 'e', "\xE1\xBB\x87" => 'e',
            "\xC3\xAD" => 'i', "\xC3\xAC" => 'i', "\xE1\xBB\x89" => 'i',
            "\xC4\xA9" => 'i', "\xE1\xBB\x8B" => 'i',
            "\xC3\xB3" => 'o', "\xC3\xB2" => 'o', "\xE1\xBB\x8F" => 'o',
            "\xC3\xB5" => 'o', "\xE1\xBB\x8D" => 'o',
            "\xC3\xB4" => 'o', "\xE1\xBB\x91" => 'o', "\xE1\xBB\x93" => 'o',
            "\xE1\xBB\x95" => 'o', "\xE1\xBB\x97" => 'o', "\xE1\xBB\x99" => 'o',
            "\xC6\xA1" => 'o', "\xE1\xBB\x9B" => 'o', "\xE1\xBB\x9D" => 'o',
            "\xE1\xBB\x9F" => 'o', "\xE1\xBB\xA1" => 'o', "\xE1\xBB\xA3" => 'o',
            "\xC3\xBA" => 'u', "\xC3\xB9" => 'u', "\xE1\xBB\xA7" => 'u',
            "\xC5\xA9" => 'u', "\xE1\xBB\xA5" => 'u',
            "\xC6\xB0" => 'u', "\xE1\xBB\xA9" => 'u', "\xE1\xBB\xAB" => 'u',
            "\xE1\xBB\xAD" => 'u', "\xE1\xBB\xAF" => 'u', "\xE1\xBB\xB1" => 'u',
            "\xC3\xBD" => 'y', "\xE1\xBB\xB3" => 'y', "\xE1\xBB\xB7" => 'y',
            "\xE1\xBB\xB9" => 'y', "\xE1\xBB\xB5" => 'y',
            "\xC4\x91" => 'd',
        ];

        return strtr($text, $map);
    }
}