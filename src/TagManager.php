<?php

declare(strict_types=1);

class TagManager
{
    private ContentLoader $contentLoader;
    private ?array $cachedItems = null;

    public function __construct(ContentLoader $contentLoader)
    {
        $this->contentLoader = $contentLoader;
    }

    private function getAllItems(): array
    {
        if ($this->cachedItems === null) {
            $this->cachedItems = $this->contentLoader->loadAll();
        }
        return $this->cachedItems;
    }

    public function getAllTags(): array
    {
        $tags = [];
        foreach ($this->getAllItems() as $item) {
            if (!empty($item['tags']) && is_array($item['tags'])) {
                foreach ($item['tags'] as $tag) {
                    $tag = trim($tag);
                    if ($tag === '') continue;
                    $tags[$tag] = ($tags[$tag] ?? 0) + 1;
                }
            }
        }
        arsort($tags);
        return $tags;
    }

    public function getAllCategories(): array
    {
        $categories = [];
        foreach ($this->getAllItems() as $item) {
            if (!empty($item['category'])) {
                $cat = trim($item['category']);
                $categories[$cat] = ($categories[$cat] ?? 0) + 1;
            }
        }
        arsort($categories);
        return $categories;
    }

    public function getPostsByTag(string $tag): array
    {
        return array_values(array_filter($this->getAllItems(), fn(array $item): bool =>
            is_array($item['tags']) && in_array($tag, $item['tags'], true)
        ));
    }

    public function getPostsByCategory(string $category): array
    {
        return array_values(array_filter($this->getAllItems(), fn(array $item): bool =>
            $item['category'] === $category
        ));
    }
}