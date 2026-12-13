<?php
/**
 * Laragon Dashboard - Projects API
 * Version: 3.1.0
 * Description: API for project management operations
 */

header('Content-Type: application/json');

// Load configuration
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/helpers.php';

// Enforce authentication
if (function_exists('check_auth')) {
    check_auth();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// CSRF check for destructive actions
if ($action === 'ignore' || $action === 'unignore') {
    $token = $_POST['csrf_token'] ?? ($_GET['csrf_token'] ?? '');
    if (!verifyCSRFToken($token)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'CSRF token validation failed']);
        exit;
    }
}

try {
    if ($action === 'list_ignored') {
        echo json_encode(['success' => true, 'ignored_projects' => getIgnoredProjects()]);
        return;
    }

    if ($action !== 'ignore' && $action !== 'unignore') {
        throw new InvalidArgumentException('Invalid action');
    }
    $projectName = $_POST['project'] ?? '';
    if (!is_string($projectName) || $projectName === '') {
        throw new InvalidArgumentException('Project name is required');
    }

    $ignore = $action === 'ignore';
    echo json_encode([
        'success' => true,
        'message' => $ignore ? 'Project ignored successfully' : 'Project unignored successfully',
        'ignored_projects' => setProjectIgnored($projectName, $ignore),
    ]);
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} catch (RuntimeException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
