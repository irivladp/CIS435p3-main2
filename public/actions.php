<?php
session_start();
require_once __DIR__ . '/../src/storage.php';
require_once __DIR__ . '/../src/csrf.php';
require_once __DIR__ . '/../src/flash.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('Invalid CSRF token.');
    header('Location: index.php');
    exit;
}

$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? '';

if ($id === '' || !in_array($action, ['complete','delete'], true)) {
    set_flash('Invalid request.');
    header('Location: index.php');
    exit;
}

$tasks = load_tasks();
$found = false;

foreach ($tasks as $i => &$task) {
    if ($task['id'] === $id) {
        $found = true;
        if ($action === 'complete') {
            if (!$task['completed']) {
                $task['completed'] = true;
                set_flash('Task marked as complete.');
            } else {
                set_flash('Task already completed.');
            }
        } else {
            unset($tasks[$i]);
            set_flash('Task deleted.');
        }
        break;
    }
}

if (!$found) {
    set_flash('Task not found.');
}

save_tasks(array_values($tasks));
header('Location: index.php');
exit;
