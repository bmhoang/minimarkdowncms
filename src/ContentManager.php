<?php

declare(strict_types=1);

class ContentManager
{
    private string $contentDir;

    public function __construct(string $contentDir)
    {
        $this->contentDir = rtrim($contentDir, '/\\');
    }

    public function save(string $type, string $slug, string $title, string $tags, string $category, string $date, string $body, string $password = ''): bool
    {
        $slug = $this->makeSlug($slug ?: $title);
        $dir = $this->contentDir . DIRECTORY_SEPARATOR . $type;

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $path = $dir . DIRECTORY_SEPARATOR . $slug . '.md';

        $frontmatter = "---\n";
        $frontmatter .= "title: " . trim($title) . "\n";
        if ($tags !== '') {
            $frontmatter .= "tags: [" . $tags . "]\n";
        }
        if ($category !== '') {
            $frontmatter .= "category: " . trim($category) . "\n";
        }
        if ($date !== '') {
            $frontmatter .= "date: " . trim($date) . "\n";
        }
        if ($password === '__keep__') {
            // Try to read existing password hash from current file
            if (file_exists($path)) {
                $existing = file_get_contents($path);
                if (preg_match('/^password:\s*(.+)$/m', $existing, $m)) {
                    $frontmatter .= "password: " . trim($m[1]) . "\n";
                }
            }
        } elseif ($password !== '') {
            $frontmatter .= "password: " . password_hash(trim($password), PASSWORD_DEFAULT) . "\n";
        }
        // if $password === '', no password line written = protection removed
        $frontmatter .= "---\n\n";

        $content = $frontmatter . $body;

        $result = file_put_contents($path, $content);
        if ($result !== false) {
            $this->rebuildIndex();
        }

        return $result !== false;
    }

    public function delete(string $type, string $slug): bool
    {
        $slug = preg_replace('/[^a-zA-Z0-9_\-]/', '', $slug);
        $path = $this->contentDir . DIRECTORY_SEPARATOR . $type . DIRECTORY_SEPARATOR . $slug . '.md';

        $real = realpath($path);
        $realBase = realpath($this->contentDir);

        if ($real === false || $realBase === false || !str_starts_with($real, $realBase)) {
            return false;
        }

        if (!file_exists($real)) {
            return false;
        }

        $result = unlink($real);
        if ($result) {
            $this->rebuildIndex();
        }

        return $result;
    }

    public function rename(string $type, string $oldSlug, string $newSlug): bool
    {
        $oldSlug = preg_replace('/[^a-zA-Z0-9_\-]/', '', $oldSlug);
        $newSlug = $this->makeSlug($newSlug);

        if ($oldSlug === $newSlug) {
            return true;
        }

        $dir = $this->contentDir . DIRECTORY_SEPARATOR . $type . DIRECTORY_SEPARATOR;
        $oldPath = $dir . $oldSlug . '.md';
        $newPath = $dir . $newSlug . '.md';

        if (!file_exists($oldPath) || file_exists($newPath)) {
            return false;
        }

        return rename($oldPath, $newPath);
    }

    private function makeSlug(string $text): string
    {
        $text = SearchEngine::normalizeVietnamese($text);
        $text = preg_replace('/[^a-z0-9\s\-]/u', '', $text);
        $text = preg_replace('/[\s]+/', '-', trim($text));
        $text = preg_replace('/-+/', '-', $text);
        $text = trim($text, '-');

        if ($text === '') {
            $text = 'untitled-' . date('YmdHis');
        }

        return $text;
    }

    private function rebuildIndex(): void
    {
        // Clear the check cache so next page load triggers rebuild
        $checkFile = CACHE_DIR . '/.last_index_check';
        if (file_exists($checkFile)) {
            @unlink($checkFile);
        }

        try {
            $contentLoader = new ContentLoader($this->contentDir);
            $parser = new MarkdownParser();
            $builder = new IndexBuilder(DB_PATH, $contentLoader, $parser);
            $builder->build();
        } catch (\Throwable $e) {
            // Index will be rebuilt on next page load
        }
    }
}