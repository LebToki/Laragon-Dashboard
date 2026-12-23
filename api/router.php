<?php

/**
 * Router and API Entry Point
 * Handles persistence logic for projects including 'ignored' status.
 */

require_once __DIR__ . '/../config.php';

function handleRequest() {
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    // Route mapping example
    if ($path === '/api/projects' && $method === 'GET') {
        echo json_encode(get_projects());
    } elseif ($path === '/api/projects' && $method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        save_project_status($data);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
    }
}

/**
 * Persists project data to the data directory.
 * Ensures 'ignored' status is correctly mapped to the persistent storage.
 */
function save_project_status($data) {
    $projectId = $data['id'] ?? null;
    $ignored = $data['ignored'] ?? false;
    
    if (!$projectId) {
        return ['success' => false, 'message' => 'ID required'];
    }

    // Load existing data
    $projects = load_all_projects();
    
    // Update or Insert
    if (isset($projects[$projectId])) {
        $projects[$projectId]['ignored'] = $ignored;
    } else {
        $projects[$projectId] = [
            'name' => $data['name'] ?? 'Unnamed',
            'ignored' => $ignored,
            'path' => $data['path'] ?? ''
        ];
    }

    save_all_projects($projects);
    return ['success' => true];
}

function load_all_projects() {
    $filePath = __DIR__ . '/../data/projects.json';
    if (!file_exists($filePath)) return [];
    
    $content = file_get_contents($filePath);
    return json_decode($content, true) ?? [];
}

function save_all_projects($projects) {
    $filePath = __DIR__ . '/../data/projects.json';
    file_put_contents($filePath, json_encode($projects, JSON_PRETTY_PRINT));
}

function get_projects() {
    return load_all_projects();
}

handleRequest();
