<?php

declare(strict_types=1);

define('ROOT_DIR', __DIR__);
define('CONTENT_DIR', ROOT_DIR . '/content');
define('DATA_DIR', ROOT_DIR . '/data');
define('CACHE_DIR', ROOT_DIR . '/cache');
define('TEMPLATE_DIR', ROOT_DIR . '/templates');
define('DB_PATH', DATA_DIR . '/search.db');

spl_autoload_register(function (string $class): void {
    $file = ROOT_DIR . '/src/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

function siteConfig(string $key, $default = null)
{
    static $cached = null;
    if ($cached === null) {
        $cached = [
            'title' => 'Mini CMS',
            'menu'  => [
                ['label' => 'Home',  'path' => '/'],
                ['label' => 'About', 'path' => 'page/about'],
            ],
        ];
        $file = DATA_DIR . '/site.php';
        if (file_exists($file)) {
            $user = include $file;
            if (is_array($user)) {
                $cached = array_replace_recursive($cached, $user);
            }
        }
    }
    return $cached[$key] ?? $default;
}

/**
 * When site config `home_tags` is a non-empty list, keep only posts that have at least one of those tags.
 * If `home_tags` is missing, empty, or not an array, returns all posts.
 */
function filterPostsForHome(array $posts): array
{
    $homeTags = siteConfig('home_tags');
    if ($homeTags === null || $homeTags === [] || !is_array($homeTags)) {
        return $posts;
    }
    $wanted = [];
    foreach ($homeTags as $t) {
        $n = mb_strtolower(trim((string) $t), 'UTF-8');
        if ($n !== '') {
            $wanted[$n] = true;
        }
    }
    if ($wanted === []) {
        return $posts;
    }
    return array_values(array_filter($posts, static function (array $post) use ($wanted): bool {
        $tags = $post['tags'] ?? [];
        if (!is_array($tags)) {
            return false;
        }
        foreach ($tags as $t) {
            $n = mb_strtolower(trim((string) $t), 'UTF-8');
            if ($n !== '' && isset($wanted[$n])) {
                return true;
            }
        }
        return false;
    }));
}



function renderTemplate(string $template, array $data = []): string
{
    extract($data, EXTR_SKIP);
    ob_start();
    include TEMPLATE_DIR . '/' . $template . '.php';
    return ob_get_clean();
}

function sendNoCacheHeaders(): void
{
    if (headers_sent()) {
        return;
    }
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

function renderPage(string $template, array $data = [], string $title = ''): void
{
    sendNoCacheHeaders();
    $content = renderTemplate($template, $data);
    echo renderTemplate('layout', [
        'content'   => $content,
        'pageTitle' => $title,
    ]);
}

function shouldRebuildIndex(): bool
{
    if (!file_exists(DB_PATH)) {
        return true;
    }

    $checkFile = CACHE_DIR . '/.last_index_check';
    if (file_exists($checkFile) && (time() - filemtime($checkFile)) < 60) {
        return false;
    }

    if (!is_dir(CACHE_DIR)) {
        mkdir(CACHE_DIR, 0755, true);
    }
    @touch($checkFile);

    $dbTime = filemtime(DB_PATH);
    if (!is_dir(CONTENT_DIR)) {
        return false;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(CONTENT_DIR, RecursiveDirectoryIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        if ($file->getExtension() === 'md' && $file->getMTime() > $dbTime) {
            return true;
        }
    }

    return false;
}

function autoRebuildIndex(): void
{
    if (!shouldRebuildIndex()) {
        return;
    }

    $contentLoader = new ContentLoader(CONTENT_DIR);
    $parser = new MarkdownParser();
    $builder = new IndexBuilder(DB_PATH, $contentLoader, $parser);
    $builder->build();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function excerpt(string $markdown, int $length = 200): string
{
    $text = strip_tags((new Parsedown())->text($markdown));
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . '...';
}

function baseUrl(string $path = ''): string
{
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
    if ($base === '.' || $base === '\\') {
        $base = '';
    }
    return $base . '/' . ltrim($path, '/');
}