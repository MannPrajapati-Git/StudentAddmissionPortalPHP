<?php
/**
 * Student Admission Portal - API Handler
 * Handles CRUD for profiles.json
 */
header('Content-Type: application/json');

$file = 'data/profiles.json';

// Ensure data directory and file exist
if (!is_dir('data')) {
    mkdir('data', 0777, true);
}
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_profiles':
        echo file_get_contents($file);
        break;

    case 'save_profile':
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        
        if (!$data) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid JSON data']);
            exit;
        }

        $profiles = json_decode(file_get_contents($file), true) ?: [];
        
        // If profile has an ID, it's an update
        if (!empty($data['id'])) {
            $found = false;
            foreach ($profiles as &$p) {
                if ($p['id'] === $data['id']) {
                    $data['timestamp'] = date('m/d/Y, h:i:s A'); // Update timestamp
                    $p = $data;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
               // Fallback: if ID provided but not found, treat as new or error
               $profiles[] = $data;
            }
        } else {
            // New Profile
            $data['id'] = 'std_' . time() . '_' . substr(md5(rand()), 0, 5);
            $data['timestamp'] = date('m/d/Y, h:i:s A');
            array_unshift($profiles, $data);
        }

        if (file_put_contents($file, json_encode($profiles, JSON_PRETTY_PRINT))) {
            echo json_encode(['status' => 'success', 'profile' => $data]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to write to storage']);
        }
        break;

    case 'delete_profile':
        $id = $_GET['id'] ?? '';
        if (!$id) {
            echo json_encode(['status' => 'error', 'message' => 'Profile ID required']);
            exit;
        }

        $profiles = json_decode(file_get_contents($file), true) ?: [];
        $countPrev = count($profiles);
        $updated = array_filter($profiles, function($p) use ($id) {
            return $p['id'] !== $id;
        });

        if (count($updated) < $countPrev) {
            file_put_contents($file, json_encode(array_values($updated), JSON_PRETTY_PRINT));
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Profile not found']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid API action']);
        break;
}
