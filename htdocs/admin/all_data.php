<?php

// 1. Set the headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// 2. THE SECRET STEP: Handle the OPTIONS request
// This tells the browser "Yes, you have permission to send data"
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 3. Now continue with your existing code
include __DIR__ . "/../config/dbcon.php";

$pagesResult = $conn->query("SELECT * FROM pages WHERE page_status = 1 AND status='published' ORDER BY id ASC");
$allPages = [];

while ($page = $pagesResult->fetch_assoc()) {
    $pageId = $page['id'];

    // Fetch sections for this page
    $sectionsResult = $conn->query("SELECT * FROM sections WHERE page_id = $pageId ORDER BY position ASC");
    $sections = [];

    while ($section = $sectionsResult->fetch_assoc()) {
        $sectionId = $section['id'];

        // Fetch fields for this section
        $fieldsResult = $conn->query("SELECT field_name, field_value FROM fields WHERE section_id = $sectionId");
        $fields = [];
        while ($field = $fieldsResult->fetch_assoc()) {
            // JSON decode the field_value
            $fields[$field['field_name']] = json_decode($field['field_value'], true);
        }

        $sections[$section['section_type']] = [
            "id" => $sectionId,
            "position" => $section['position'],
            "fields" => $fields
        ];
    }

    // Use slug as key for easy access in React
    $allPages[$page['slug']] = [
        "id" => $pageId,
        "title" => $page['title'],
        "sections" => $sections
    ];
}

// Return JSON
echo json_encode($allPages);
