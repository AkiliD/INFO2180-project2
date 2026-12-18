<?php

function sendResponse(int $statusCode, array $data)
{
    http_response_code($statusCode);

    $data['success'] = ($statusCode >= 200 && $statusCode < 300);

    echo json_encode($data);

    exit;
}


function errorResponse(int $statusCode, string $message)
{
    sendResponse(
        $statusCode, 
        ['message' => $message]
    );
}
