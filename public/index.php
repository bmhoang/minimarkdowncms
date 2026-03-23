<?php

require __DIR__ . '/../bootstrap.php';

session_start();

autoRebuildIndex();

$router = new Router();
$contentLoader = new ContentLoader(CONTENT_DIR);
$parser = new MarkdownParser();
$tagManager = new TagManager($contentLoader);

function isContentUnlocked(string $type, string $slug): bool
{
    return !empty($_SESSION['unlocked'][$type][$slug]);
}

function unlockContent(string $type, string $slug): void
{
    $_SESSION['unlocked'][$type][$slug] = true;
}

function checkPasswordGate(array $item, string $type): bool
{
    $slug = $item['slug'];
    $hash = $item['password'] ?? '';

    if ($hash === '') {
        return true; // No password set
    }

    if (isContentUnlocked($type, $slug)) {
        return true; // Already unlocked in session
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_content_password'])) {
        $input = $_POST['_content_password'] ?? '';
        if (password_verify($input, $hash)) {
            unlockContent($type, $slug);
            // Redirect to GET to clear POST data
            header('Location: ' . $_SERVER['REQUEST_URI']);
            exit;
        }
        // Wrong password - will show gate with error
        $_SESSION['pw_error_' . $type . '_' . $slug] = true;
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }

    return false; // Needs password
}

$router->add('/', function () use ($contentLoader, $tagManager) {
    $posts = filterPostsForHome($contentLoader->loadByType('posts'));
    renderPage('home', [
        'posts'      => $posts,
        'tags'       => $tagManager->getAllTags(),
        'categories' => $tagManager->getAllCategories(),
    ], 'Home');
});

$router->add('/post/{slug}', function (array $params) use ($contentLoader, $parser) {
    $post = $contentLoader->loadBySlug('posts', $params['slug']);
    if ($post === null) {
        http_response_code(404);
        renderPage('404', [], '404 - Not Found');
        return;
    }

    if (!checkPasswordGate($post, 'posts')) {
        $errorKey = 'pw_error_posts_' . $post['slug'];
        $hasError = !empty($_SESSION[$errorKey]);
        unset($_SESSION[$errorKey]);
        renderPage('password_gate', [
            'item'  => $post,
            'error' => $hasError,
        ], 'Protected: ' . $post['title']);
        return;
    }

    $html = $parser->parse($post['body']);
    renderPage('post', ['post' => $post, 'html' => $html], $post['title']);
});

$router->add('/page/{slug}', function (array $params) use ($contentLoader, $parser) {
    $page = $contentLoader->loadBySlug('pages', $params['slug']);
    if ($page === null) {
        http_response_code(404);
        renderPage('404', [], '404 - Not Found');
        return;
    }

    if (!checkPasswordGate($page, 'pages')) {
        $errorKey = 'pw_error_pages_' . $page['slug'];
        $hasError = !empty($_SESSION[$errorKey]);
        unset($_SESSION[$errorKey]);
        renderPage('password_gate', [
            'item'  => $page,
            'error' => $hasError,
        ], 'Protected: ' . $page['title']);
        return;
    }

    $html = $parser->parse($page['body']);
    renderPage('post', ['post' => $page, 'html' => $html], $page['title']);
});

$router->add('/search', function () {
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
    renderPage('search', ['query' => $query, 'results' => $results], 'Search');
});

$router->add('/tag/{tag}', function (array $params) use ($tagManager) {
    $tag = urldecode($params['tag']);
    $posts = $tagManager->getPostsByTag($tag);
    renderPage('tag', ['tag' => $tag, 'posts' => $posts], 'Tag: ' . $tag);
});

$router->add('/category/{category}', function (array $params) use ($tagManager) {
    $category = urldecode($params['category']);
    $posts = $tagManager->getPostsByCategory($category);
    renderPage('category', ['category' => $category, 'posts' => $posts], 'Category: ' . $category);
});

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$router->dispatch($uri);