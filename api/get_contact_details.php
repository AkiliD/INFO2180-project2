<?php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../db.php";



$contact_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

if ( $contact_id === false){ 
    http_response_code(400);    
    echo json_encode([
    'success' => false
]);
    exit;
} 


$sql = "SELECT
    c.*,
    CONCAT(cn.firstname, ' ', cn.lastname) AS creator_name,
    CONCAT(an.firstname, ' ', an.lastname) AS assignee_name
FROM contacts c
INNER JOIN users cn ON c.created_by = cn.id
INNER JOIN users an ON c.assigned_to = an.id
WHERE c.id = :contact_id";

$contact = selectOne($conn, $sql, ["contact_id" => $contact_id]);

if ($contact === false){
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'response' => 'No matching data found'
    ]);
} else {
    http_response_code(200);
    echo json_encode([
    'success' => true,
    'response' => $contact
    ]);
}



exit;