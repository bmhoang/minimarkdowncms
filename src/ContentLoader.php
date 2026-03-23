<?php

declare(strict_types=1);

class ContentLoader
{
    private string $contentDir;

    public function __construct(string $contentDir)
    {
        $this->contentDir = rtrim($contentDir, '/\\');
    }

    public function loadAll(): array
    {
        if (!is_dir($this->contentDir)) {
            return [];
        }

        $items = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->contentDir, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->getExtension() !== 'md') {
                continue;
            }
            $item = $this->loadFile($file->getPathname());
            if ($item !== null) {
                $items[] = $item;
            }
        }

        usort($items, fn(array $a, array $b) =>
            strtotime($b['date'] ?: '1970-01-01') - strtotime($a['date'] ?: '1970-01-01')
        );

        return $items;
    }

    public function loadBySlug(string $type, string $slug): ?array
    {
        $slug = $this->sanitizeSlug($slug);
        $path = $this->contentDir . DIRECTORY_SEPARATOR . $type . DIRECTORY_SEPARATOR . $slug . '.md';
        return file_exists($path) ? $this->loadFile($path) : null;
    }

    public function loadByType(string $type): array
    {
        $dir = $this->contentDir . DIRECTORY_SEPARATOR . $type;
        if (!is_dir($dir)) {
            return [];
        }

        $items = [];
        foreach (glob($dir . DIRECTORY_SEPARATOR . '*.md') as $file) {
            $item = $this->loadFile($file);
            if ($item !== null) {
                $items[] = $item;
            }
        }

        usort($items, fn(array $a, array $b) =>
            strtotime($b['date'] ?: '1970-01-01') - strtotime($a['date'] ?: '1970-01-01')
        );

        return $items;
    }

    public function loadFile(string $path): ?array
    {
        $realPath = realpath($path);
        $realContentDir = realpath($this->contentDir);

        if ($realPath === false || $realContentDir === false) {
            return null;
        }
        if (!str_starts_with($realPath, $realContentDir)) {
            return null;
        }

        $raw = file_get_contents($realPath);
        if ($raw === false) {
            return null;
        }

        $meta = [];
        $body = $raw;

        if (preg_match('/\A---\s*\r?\n(.*?)\r?\n---\s*\r?\n(.*)\z/s', $raw, $matches)) {
            $meta = $this->parseFrontmatter($matches[1]);
            $body = $matches[2];
        }

        $slug = pathinfo($realPath, PATHINFO_FILENAME);
        $relativePath = str_replace(
            [$realContentDir . DIRECTORY_SEPARATOR, $realContentDir . '/'],
            '',
            $realPath
        );
        $type = str_replace('\\', '/', dirname($relativePath));

        return [
            'title'        => $meta['title'] ?? ucfirst(str_replace('-', ' ', $slug)),
            'slug'         => $slug,
            'tags'         => $meta['tags'] ?? [],
            'category'     => $meta['category'] ?? '',
            'date'         => $meta['date'] ?? '',
            'password'     => $meta['password'] ?? '',
            'body'         => $body,
            'raw_markdown' => $raw,
            'path'         => str_replace('\\', '/', $relativePath),
            'type'         => $type,
        ];
    }

    private function parseFrontmatter(string $frontmatter): array
    {
        $meta = [];
        foreach (explode("\n", $frontmatter) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (preg_match('/^(\w+):\s*(.+)$/', $line, $m)) {
                $key = $m[1];
                $value = trim($m[2]);
                if (preg_match('/^\[(.+)\]$/', $value, $arr)) {
                    $value = array_map('trim', explode(',', $arr[1]));
                }
                $meta[$key] = $value;
            }
        }
        return $meta;
    }

    private function sanitizeSlug(string $slug): string
    {
        return preg_replace('/[^a-zA-Z0-9_\-]/', '', $slug);
    }
}