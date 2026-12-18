
<?php

$host = "localhost";
$dbname = "dolphin_crm";
$username = "root";
$password = "root"; // To be updated to match configured password. Schema to be updated to create a default user to be used by all. 

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Set error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get database results as associative arrays
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("Database connection failed: " . $e->getMessage());

    http_response_code(500);
    exit("Database connection failed.");
}

/* Function used to simplify the logic of completing a SELECT query, and returns and array of all results. 
*  $sql takes the SQL statement string with binded params: eg. SELECT * FROM users WHERE id = :user_id
*  $param takes an array with the binding pairings: eg [user_id => $contact_id]
*/ 
function selectAll(PDO $conn, string $sql, array $param): array|bool
{
    $stmt = $conn->prepare($sql);
    $stmt->execute($param);
    return $stmt->fetchAll();
}

/* Function used to simplify the logic of completing a SELECT query, and returns and array of only the top result. 
*  $sql takes the SQL statement string with binded params: eg. SELECT * FROM users WHERE id = :user_id
*  $param takes an array with the binding pairings: eg [user_id => $contact_id]
*/ 
function selectOne(PDO $conn, string $sql, array $param): array 
{
    $stmt = $conn->prepare($sql);
    $stmt->execute($param);
    return $stmt->fetchAll();
}

/* Function used to simplify the logic of completing a INSERT or UPDATE queries and returns a count of updated/inserted entires
*  $sql takes the SQL statement string with binded params: eg. SELECT * FROM users WHERE id = :user_id
*  $param takes an array with the binding pairings: eg [user_id => $contact_id]
*/ 
function execute(PDO $conn,string $sql, array $param): int 
{
    $stmt = $conn->prepare($sql);
    $stmt->execute($param);
    return $stmt->rowCount();
}

?>