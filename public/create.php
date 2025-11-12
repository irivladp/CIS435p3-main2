<?php
session_start();
require_once __DIR__ . '/../src/storage.php';
require_once __DIR__ . '/../src/validation.php';
require_once __DIR__ . '/../src/csrf.php';
require_once __DIR__ . '/../src/flash.php';

$errors = [];
$old = ['title'=>'','description'=>'','priority'=>'Low','due'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors['form'] = 'Invalid CSRF token.';
    } else {
        [$errors, $clean] = validate_create_task($_POST);
        if (empty($errors)) {
            $tasks = load_tasks();
            $tasks[] = [
                'id' => uniqid('', true),
                'title' => $clean['title'],
                'description' => $clean['description'],
                'priority' => $clean['priority'],
                'due' => $clean['due'],
                'completed' => false
            ];
            save_tasks($tasks);
            set_flash('Task created successfully.');
            header('Location: index.php');
            exit;
        } else {
            $old = array_merge($old, $_POST);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Task</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<h1>Create Task</h1>

<?php if (!empty($errors['form'])): ?>
<p class="error"><?= htmlspecialchars($errors['form']) ?></p>
<?php endif; ?>

<form method="post" action="create.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token()) ?>">

    <label for="title">Title</label>
    <input id="title" type="text" name="title" value="<?= htmlspecialchars($old['title']) ?>">
    <?php if (isset($errors['title'])): ?><span class="error"><?= htmlspecialchars($errors['title']) ?></span><?php endif; ?>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3"><?= htmlspecialchars($old['description']) ?></textarea>

    <label for="priority">Priority</label>
    <select id="priority" name="priority">
        <?php foreach (['Low','Medium','High'] as $p): ?>
        <option value="<?= $p ?>" <?= $old['priority'] === $p ? 'selected' : '' ?>><?= $p ?></option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['priority'])): ?><span class="error"><?= htmlspecialchars($errors['priority']) ?></span><?php endif; ?>

    <label for="due">Due Date (YYYY-MM-DD)</label>
    <input id="due" type="date" name="due" value="<?= htmlspecialchars($old['due']) ?>">
    <?php if (isset($errors['due'])): ?><span class="error"><?= htmlspecialchars($errors['due']) ?></span><?php endif; ?>

    <button type="submit">Save Task</button>
</form>

<p class="back"><a href="index.php">Back to List</a></p>
</body>
</html>
