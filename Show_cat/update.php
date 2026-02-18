<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ===== รับค่า =====
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        header("Location: index.php");
        exit;
    }

    $name_th = $_POST['name_th'] ?? '';
    $name_en = $_POST['name_en'] ?? '';
    $description = $_POST['description'] ?? '';
    $characteristics = $_POST['characteristics'] ?? '';
    $care_instructions = $_POST['care_instructions'] ?? '';
    $is_visible = isset($_POST['is_visible']) ? (int)$_POST['is_visible'] : 1;
    $old_image = $_POST['old_image'] ?? '';

    // ===== โฟลเดอร์อัปโหลด =====
    $upload_dir = __DIR__ . "/uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // ===== จัดการรูป =====
    $image_url = $old_image;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

        $allowed_ext = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_ext)) {

            // ลบรูปเก่า (ถ้ามี)
            if (!empty($old_image) && is_file($upload_dir . $old_image)) {
                @unlink($upload_dir . $old_image);
            }

            // ตั้งชื่อไฟล์ใหม่
            $new_file_name = time() . "_" . uniqid() . "." . $ext;

            // อัปโหลดไฟล์
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_file_name)) {
                $image_url = $new_file_name;
            }
        }
    }

    // ===== UPDATE Database =====
    $sql = "UPDATE catbreeds SET
        name_th = ?,
        name_en = ?,
        description = ?,
        characteristics = ?,
        care_instructions = ?,
        image_url = ?,
        is_visible = ?
        WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssii",
        $name_th,
        $name_en,
        $description,
        $characteristics,
        $care_instructions,
        $image_url,
        $is_visible,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "เกิดข้อผิดพลาด: " . mysqli_error($conn);
    }
}
?>
