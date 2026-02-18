<?php
// api_delete_cat.php
header("Content-Type: application/json");
require_once "db_connect.php";

$id = $_GET['id'] ?? null;

if ($id && is_numeric($id)) {
    $stmt = mysqli_prepare($conn, "DELETE FROM catbreeds WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["status" => "success", "message" => "ลบข้อมูลเรียบร้อย"]);
    } else {
        echo json_encode(["status" => "error", "message" => "ไม่สามารถลบข้อมูลได้"]);
    }
}