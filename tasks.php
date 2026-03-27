<?php
header('Content-Type: application/json');

$tasksFile = 'tasks.json';

if (!file_exists($tasksFile)) {
    file_put_contents($tasksFile, json_encode([]));
}

$tasks = json_decode(file_get_contents($tasksFile), true);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get':
        echo json_encode($tasks);
        break;

    case 'add':
        $input = json_decode(file_get_contents('php://input'), true);
        $newTask = [
            'id' => uniqid(),
            'title' => $input['title'],
            'description' => $input['description']
        ];
        $tasks[] = $newTask;
        file_put_contents($tasksFile, json_encode($tasks));
        echo json_encode(['success' => true]);
        break;

    case 'edit':
        $input = json_decode(file_get_contents('php://input'), true);
        foreach ($tasks as &$task) {
            if ($task['id'] == $input['id']) {
                $task['title'] = $input['title'];
                $task['description'] = $input['description'];
                break;
            }
        }
        file_put_contents($tasksFile, json_encode($tasks));
        echo json_encode(['success' => true]);
        break;

    case 'delete':
        $input = json_decode(file_get_contents('php://input'), true);
        $tasks = array_filter($tasks, function ($task) use ($input) {
            return $task['id'] != $input['id'];
        });
        file_put_contents($tasksFile, json_encode(array_values($tasks)));
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['error' => 'Action inconnue']);
        break;
}
