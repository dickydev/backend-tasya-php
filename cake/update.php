<?php
include "../config/header.php";
include "../config/db.php";

$input = json_decode(file_get_contents("php://input"), true);

$id = $input["id"] ?? null;
$name = $input["name"] ?? "";
$price = $input["price"] ?? "";
$image = $input["image"] ?? null;

if (!$id || $name === "" || $price === "") {
    echo json_encode([
        "success" => false,
        "message" => "ID, nama, dan harga wajib diisi"
    ]);
    exit;
}

$query = "
    UPDATE cakes 
    SET name='$name', price='$price', image='$image'
    WHERE id=$id
";

if (mysqli_query($conn, $query)) {
    echo json_encode([
        "success" => true,
        "message" => "Data berhasil diperbarui",
        "data" => [
            "id" => $id,
            "name" => $name,
            "price" => $price,
            "image" => $image
        ]
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Gagal memperbarui data"
    ]);
}
?>
