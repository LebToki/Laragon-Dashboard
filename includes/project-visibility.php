<?php

/**
 * Read both historical stores until the first successful update migrates them.
 */
function getIgnoredProjects(): array
{
    $dataDir = dirname(__DIR__) . '/data';
    $saved = readProjectIgnoreJson($dataDir . '/ignored_projects.json');
    if (isset($saved['ignored_projects']) && is_array($saved['ignored_projects'])) {
        return $saved['ignored_projects'];
    }

    $preferences = readProjectIgnoreJson($dataDir . '/preferences.json');
    $legacy = $preferences['ignored_projects'] ?? [];
    $names = array_merge($saved, is_array($legacy) ? $legacy : []);
    return array_values(array_unique(array_filter($names, 'is_string')));
}

function readProjectIgnoreJson(string $path): array
{
    $data = json_decode((string) @file_get_contents($path), true);
    return is_array($data) ? $data : [];
}

/**
 * Serialize changes and replace the list atomically so readers see a complete file.
 */
function setProjectIgnored(string $projectName, bool $ignore): array
{
    $dataDir = dirname(__DIR__) . '/data';
    if (!is_dir($dataDir) && !@mkdir($dataDir, 0755, true) && !is_dir($dataDir)) {
        throw new RuntimeException('Failed to create project preferences directory.');
    }

    $file = $dataDir . '/ignored_projects.json';
    $lock = @fopen($file . '.lock', 'c');
    if ($lock === false) {
        throw new RuntimeException('Failed to open the ignored projects lock.');
    }

    $temporary = false;
    try {
        if (!flock($lock, LOCK_EX)) {
            throw new RuntimeException('Failed to lock the ignored projects list.');
        }

        $names = getIgnoredProjects();
        if ($ignore && !in_array($projectName, $names, true)) {
            $names[] = $projectName;
        } elseif (!$ignore) {
            $names = array_values(array_filter($names, static function ($name) use ($projectName) {
                return $name !== $projectName;
            }));
        }

        $json = json_encode(['ignored_projects' => $names], JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE);
        $temporary = @tempnam($dataDir, 'ignored-');
        if ($temporary === false || @file_put_contents($temporary, $json) !== strlen($json) || !@rename($temporary, $file)) {
            throw new RuntimeException('Failed to save the ignored projects list.');
        }
        $temporary = false;
        return $names;
    } finally {
        if ($temporary !== false) {
            @unlink($temporary);
        }
        fclose($lock);
    }
}
