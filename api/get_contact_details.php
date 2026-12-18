<?php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/response_helper.php";

// Validate that the contact ID is a positive integer.
$contact_id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);
// If 'id' value is null or invalid
if ( $contact_id === false){ 
    errorResponse(400, "A valid contact ID is required.");
} 

/*  SQL statement for querying database:
    Two joins are used to retrieve user's associated with contact.
*/
require_once __DIR__ . "/../db.php"; // Create link once id is validated. 

$sql = "SELECT
    c.*,
    CONCAT(cn.firstname, ' ', cn.lastname) AS creator_name,
    CONCAT(an.firstname, ' ', an.lastname) AS assignee_name
FROM contacts c
INNER JOIN users cn ON c.created_by = cn.id
INNER JOIN users an ON c.assigned_to = an.id
WHERE c.id = :contact_id";

// Returns top matching item, if none exists returns false.
try {
    $contact = selectOne($conn, $sql, ["contact_id" => $contact_id]);

    if ($contact === false){
    errorResponse(404, "Contact not found"); // No contact found, error response. 
    }

    sendResponse(200, ['contact' => $contact]); // Successful - value returned!
} 
catch (PDOException $e) {
    errorResponse(500, "An unexpected error occurred while retrieving the contact."); // Database connection or SQL syntax issues. 
}





