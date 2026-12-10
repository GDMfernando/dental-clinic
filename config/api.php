<?php
// Sends a JSON reply with a status code and stops the script.
function sendJson($status, $data)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}