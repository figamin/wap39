<?php
// Configuration
$log_file = 'online_users.json'; // File to store timestamps
$time_limit = 300; // 5 minutes in seconds

// 1. Get User's Unique ID (Hashed IP for privacy)
$user_id = md5($_SERVER['REMOTE_ADDR']);
$current_time = time();

// 2. Read existing data
$data = [];
if (file_exists($log_file)) {
    $data = json_decode(file_get_contents($log_file), true);
}

// 3. Update/Add current user
$data[$user_id] = $current_time;

// 4. Clean up: Remove users who haven't loaded a page in 5 minutes
foreach ($data as $id => $timestamp) {
    if ($current_time - $timestamp > $time_limit) {
        unset($data[$id]);
    }
}

// 5. Save updated data
file_put_contents($log_file, json_encode($data));

// 6. Output the count as JSON
header('Content-Type: application/json');
echo json_encode(['count' => count($data)]);
?>