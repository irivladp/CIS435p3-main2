<?php
function validate_create_task(array $input): array {
    $errors = [];
    $title = trim($input['title'] ?? '');
    $description = trim($input['description'] ?? '');
    $priority = trim($input['priority'] ?? '');
    $due = trim($input['due'] ?? '');

    if ($title === '') {
        $errors['title'] = 'Title is required.';
    } elseif (mb_strlen($title) > 255) {
        $errors['title'] = 'Title is too long.';
    }

    $valid = ['Low','Medium','High'];
    if ($priority === '') $priority = 'Low';
    if (!in_array($priority, $valid, true)) {
        $errors['priority'] = 'Invalid priority.';
    }

    if ($due !== '') {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $due)) {
            $errors['due'] = 'Date must be YYYY-MM-DD.';
        } else {
            [$y,$m,$d] = explode('-', $due);
            if (!checkdate((int)$m,(int)$d,(int)$y)) {
                $errors['due'] = 'Invalid date.';
            }
        }
    }

    $sanitized = [
        'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
        'description' => htmlspecialchars($description, ENT_QUOTES, 'UTF-8'),
        'priority' => $priority,
        'due' => $due
    ];
    return [$errors, $sanitized];
}
