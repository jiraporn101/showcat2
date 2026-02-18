<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name_th = $_POST['name_th'] ?? '';
    $name_en = $_POST['name_en'] ?? '';
    $description = $_POST['description'] ?? '';
    $characteristics = $_POST['characteristics'] ?? '';
    $care_instructions = $_POST['care_instructions'] ?? '';
    $is_visible = isset($_POST['is_visible']) ? (int)$_POST['is_visible'] : 1;

    /* ===== Upload Image ===== */
    $image_url = "";

    if (!empty($_FILES['image']['name'])) {

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {

            $upload_dir = __DIR__ . "/uploads/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $new_file_name = time() . "_" . uniqid() . "." . $ext;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_file_name)) {
                $image_url = $new_file_name;
            }
        }
    }

    /* ===== SQL (Prepared Statement จริง) ===== */
    $sql = "INSERT INTO catbreeds 
    (name_th, name_en, description, characteristics, care_instructions, image_url, is_visible)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssi",
        $name_th,
        $name_en,
        $description,
        $characteristics,
        $care_instructions,
        $image_url,
        $is_visible
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "SQL Error: " . mysqli_error($conn);
    }
}
?>
