<?php
function get_tasks_file_path(): string {
    return __DIR__ . '/../data/tasks.json';
}

function load_tasks(): array {
    $file = get_tasks_file_path();
    if (!file_exists($file)) return [];
    $json = file_get_contents($file);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

function save_tasks(array $tasks): void {
    $file = get_tasks_file_path();
    file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
}
