<?php
// api_get_cats.php
header("Content-Type: application/json; charset=UTF-8");
require_once "db_connect.php"; // ใช้ไฟล์เชื่อมต่อเดิม

$sql = "SELECT * FROM catbreeds ORDER BY id DESC";
$res = $conn->query($sql);

$cats = [];
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $cats[] = $row;
    }
}

// คืนค่าเป็น JSON เพื่อให้ระบบอื่นหรือ JavaScript เรียกใช้
echo json_encode($cats);