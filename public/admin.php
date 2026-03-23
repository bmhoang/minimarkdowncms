<?php

require __DIR__ . '/../bootstrap.php';

sendNoCacheHeaders();

session_start();

$adminPassword = trim(@file_get_contents(ROOT_DIR . '/data/.admin_password') ?: '');
if ($adminPassword === '') {
    $adminPassword = 'admin';
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }
    file_put_contents(ROOT_DIR . '/data/.admin_password', password_hash('admin', PASSWORD_DEFAULT));
    $adminPassword = 'hashed';
}

function adminUrl(string $path = ''): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? '/admin.php';
    return $script . ($path !== '' ? '?' . $path : '');
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: ' . adminUrl('action=login'));
        exit;
    }
}

function verifyPassword(string $input): bool
{
    $hashFile = ROOT_DIR . '/data/.admin_password';
    if (!file_exists($hashFile)) {
        return $input === 'admin';
    }
    $stored = trim(file_get_contents($hashFile));
    if (password_verify($input, $stored)) {
        return true;
    }
    return $input === $stored;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): bool
{
    $token = $_POST['_token'] ?? '';
    return hash_equals(csrfToken(), $token);
}

function renderAdmin(string $template, array $data = []): void
{
    $data['csrf'] = csrfToken();
    $content = renderTemplate('admin/' . $template, $data);
    echo renderTemplate('admin/layout', [
        'content'   => $content,
        'pageTitle' => $data['pageTitle'] ?? 'Admin',
    ]);
}

function flashMessage(string $msg, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $msg, 'type' => $type];
}

function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

$action = $_GET['action'] ?? 'list';

// Login / Logout
if ($action === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (verifyPassword($_POST['password'] ?? '')) {
            $_SESSION['admin_logged_in'] = true;
            session_regenerate_id(true);
            header('Location: ' . adminUrl());
            exit;
        }
        $error = 'Invalid password.';
    }
    renderAdmin('login', ['error' => $error ?? '', 'pageTitle' => 'Login']);
    exit;
}

if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    header('Location: ' . adminUrl('action=login'));
    exit;
}

requireLogin();

$contentLoader = new ContentLoader(CONTENT_DIR);
$contentManager = new ContentManager(CONTENT_DIR);

// List all content
if ($action === 'list') {
    $posts = $contentLoader->loadByType('posts');
    $pages = $contentLoader->loadByType('pages');
    renderAdmin('list', [
        'posts'     => $posts,
        'pages'     => $pages,
        'flash'     => getFlash(),
        'pageTitle' => 'Dashboard',
    ]);
    exit;
}

// New content
if ($action === 'new') {
    $type = $_GET['type'] ?? 'posts';
    if ($type !== 'posts' && $type !== 'pages') $type = 'posts';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
        $title    = trim($_POST['title'] ?? '');
        $slug     = trim($_POST['slug'] ?? '');
        $tags     = trim($_POST['tags'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $date     = trim($_POST['date'] ?? date('Y-m-d'));
        $body     = $_POST['body'] ?? '';

        if ($title === '') {
            $error = 'Title is required.';
        } else {
            $password = ($_POST['content_password'] ?? '');
            $ok = $contentManager->save($type, $slug, $title, $tags, $category, $date, $body, $password);
            if ($ok) {
                flashMessage('Content created successfully.');
                header('Location: ' . adminUrl());
                exit;
            }
            $error = 'Failed to save file.';
        }
    }

    renderAdmin('editor', [
        'mode'              => 'new',
        'type'              => $type,
        'title'             => $title ?? '',
        'slug'              => $slug ?? '',
        'tags'              => $tags ?? '',
        'category'          => $category ?? '',
        'date'              => $date ?? date('Y-m-d'),
        'body'              => $body ?? '',
        'isPasswordProtected' => false,
        'error'             => $error ?? '',
        'pageTitle'         => 'New ' . ($type === 'posts' ? 'Post' : 'Page'),
    ]);
    exit;
}

// Edit content
if ($action === 'edit') {
    $type = $_GET['type'] ?? 'posts';
    $slug = $_GET['slug'] ?? '';

    if ($type !== 'posts' && $type !== 'pages') $type = 'posts';

    $item = $contentLoader->loadBySlug($type, $slug);
    if ($item === null) {
        flashMessage('Content not found.', 'error');
        header('Location: ' . adminUrl());
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
        $title    = trim($_POST['title'] ?? '');
        $newSlug  = trim($_POST['slug'] ?? '');
        $tags     = trim($_POST['tags'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $date     = trim($_POST['date'] ?? '');
        $body     = $_POST['body'] ?? '';

        if ($title === '') {
            $error = 'Title is required.';
        } else {
            if ($newSlug !== '' && $newSlug !== $slug) {
                $contentManager->rename($type, $slug, $newSlug);
                $slug = preg_replace('/[^a-zA-Z0-9_\-]/', '', $newSlug);
            }

            // Handle password: remove if checked, update if new value given, keep existing if blank
            $removePassword = !empty($_POST['remove_password']);
            $newPassword = trim($_POST['content_password'] ?? '');
            $passwordToSave = '';
            if ($removePassword) {
                $passwordToSave = ''; // clear it
            } elseif ($newPassword !== '') {
                $passwordToSave = $newPassword; // set new
            } else {
                $passwordToSave = '__keep__'; // signal to keep existing hash
            }

            $ok = $contentManager->save($type, $slug, $title, $tags, $category, $date, $body, $passwordToSave);
            if ($ok) {
                flashMessage('Content updated successfully.');
                header('Location: ' . adminUrl());
                exit;
            }
            $error = 'Failed to save file.';
        }

        $item = ['title' => $title, 'slug' => $slug, 'tags' => $tags, 'category' => $category, 'date' => $date, 'body' => $body, 'password' => $item['password'] ?? ''];
    }

    $tagsStr = is_array($item['tags']) ? implode(', ', $item['tags']) : ($item['tags'] ?? '');

    renderAdmin('editor', [
        'mode'              => 'edit',
        'type'              => $type,
        'title'             => $item['title'],
        'slug'              => $item['slug'],
        'tags'              => $tagsStr,
        'category'          => $item['category'],
        'date'              => $item['date'],
        'body'              => $item['body'],
        'isPasswordProtected' => !empty($item['password']),
        'error'             => $error ?? '',
        'pageTitle'         => 'Edit: ' . $item['title'],
    ]);
    exit;
}

// Delete content
if ($action === 'delete') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
        $type = $_POST['type'] ?? '';
        $slug = $_POST['slug'] ?? '';

        if ($contentManager->delete($type, $slug)) {
            flashMessage('Content deleted.');
        } else {
            flashMessage('Failed to delete.', 'error');
        }
    }
    header('Location: ' . adminUrl());
    exit;
}

// Change password
if ($action === 'password') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf()) {
        $newPass = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($newPass) < 4) {
            $error = 'Password must be at least 4 characters.';
        } elseif ($newPass !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            file_put_contents(ROOT_DIR . '/data/.admin_password', password_hash($newPass, PASSWORD_DEFAULT));
            flashMessage('Password changed successfully.');
            header('Location: ' . adminUrl());
            exit;
        }
    }

    renderAdmin('password', [
        'error'     => $error ?? '',
        'pageTitle' => 'Change Password',
    ]);
    exit;
}

header('Location: ' . adminUrl());