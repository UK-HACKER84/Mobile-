<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

if (!isset($_GET['q'])) {
    echo json_encode(["error" => "Missing query"]);
    exit;
}

$q = urlencode($_GET['q']);

// Search Device
$search = file_get_contents("https://api-mobilespecs.azharimm.dev/v2/search?query=$q");
$searchData = json_decode($search, true);

if (!$searchData["status"] || count($searchData["data"]["phones"]) == 0) {
    echo json_encode(["error" => "No device found"]);
    exit;
}

$slug = $searchData["data"]["phones"][0]["slug"];

// Fetch Details
$details = file_get_contents("https://api-mobilespecs.azharimm.dev/v2/$slug");

echo $details;
?>