<?php
header('Content-Type: application/json');

echo json_encode([
    "project" => "Dapur Sahda - Cake Shop API",
    "author"  => "Dicky Fernando",
    "status"  => "API is running",
    "endpoints" => [
        "GET    /cake/read.php",
        "POST   /cake/create.php",
        "POST   /cake/update.php",
        "POST   /cake/delete.php",
        "GET    /cake/download.php?file=nama_file.jpg"
    ]
]);
