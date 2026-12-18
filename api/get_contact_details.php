<?php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../db.php";

echo json_encode([
    'success' => true,
    'message' => 'Authentication successful.',
    'firstname' => $_SESSION['firstname'],
    'user_id' => $_SESSION['user_id'],
    'role' => $_SESSION['role']
]);

exit;