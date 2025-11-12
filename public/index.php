<?php
session_start();
require_once __DIR__ . '/../src/storage.php';
require_once __DIR__ . '/../src/flash.php';
require_once __DIR__ . '/../src/csrf.php';

$flash = get_flash();
$token = generate_csrf_token();
$tasks = load_tasks();

$q = trim($_GET['q'] ?? '');
$priorityFilter = $_GET['priority'] ?? '';

if ($q !== '' || $priorityFilter !== '') {
    $tasks = array_filter($tasks, function($t) use ($q, $priorityFilter) {
        $m1 = $q === '' || stripos($t['title'], $q) !== false || stripos($t['description'], $q) !== false;
        $m2 = $priorityFilter === '' || strcasecmp($t['priority'], $priorityFilter) === 0;
        return $m1 && $m2;
    });
}

usort($tasks, function($a, $b){
    $o = ['High'=>3,'Medium'=>2,'Low'=>1];
    return ($o[$b['priority']] ?? 0) <=> ($o[$a['priority']] ?? 0);
});

$total = count(load_tasks());
$shown = count($tasks);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TaskPad PHP</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <h1>TaskPad PHP</h1>
    <a href="create.php">+ New Task</a>
</header>

<?php if ($flash): ?>
<p class="flash"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<form method="get" class="filter" action="index.php">
    <label for="q">Search</label>
    <input id="q" type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search tasks">
    <label for="priority">Priority</label>
    <select id="priority" name="priority">
        <option value="">All</option>
        <?php foreach (['Low','Medium','High'] as $p): ?>
            <option value="<?= $p ?>" <?= $priorityFilter === $p ? 'selected' : '' ?>><?= $p ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filter</button>
    <a href="index.php">Reset</a>
</form>

<?php if (empty(load_tasks())): ?>
<p class="empty">No tasks yet. Create your first one.</p>
<?php elseif ($shown === 0): ?>
<p class="empty">No matches found.</p>
<?php else: ?>
<p class="count">Showing <?= $shown ?> of <?= $total ?> tasks</p>
<ul>
    <?php foreach ($tasks as $task): ?>
    <li class="<?= $task['completed'] ? 'completed' : '' ?>">
        <div class="task-main">
            <strong><?= htmlspecialchars($task['title']) ?></strong>
            <span class="badge <?= htmlspecialchars($task['priority']) ?>"><?= htmlspecialchars($task['priority']) ?></span>
            <?php if ($task['completed']): ?>
                <span class="badge state-completed">Completed</span>
            <?php else: ?>
                <span class="badge state-open">Open</span>
            <?php endif; ?>
            <?php if (!empty($task['due'])): ?>
                <span class="due">Due: <?= htmlspecialchars($task['due']) ?></span>
            <?php endif; ?>
        </div>
        <div class="task-actions">
            <?php if (!$task['completed']): ?>
            <form method="post" action="actions.php">
                <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']) ?>">
                <input type="hidden" name="action" value="complete">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
                <button type="submit">Complete</button>
            </form>
            <?php endif; ?>
            <form method="post" action="actions.php">
                <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
                <button type="submit">Delete</button>
            </form>
        </div>
    </li>
    <?php endforeach; ?>
</ul>
<?php endif; ?>
</body>
</html>
