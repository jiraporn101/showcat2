<?php
require_once "db_connect.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM catbreeds WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขข้อมูลสายพันธุ์แมว</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body { background:#f4f7f6; font-family:'Sarabun',sans-serif; }
.card { border-radius:20px; }
</style>
</head>

<body>
<div class="container mt-5 mb-5">
<div class="card shadow col-md-8 mx-auto">
<div class="card-header bg-warning text-dark text-center">
<h4 class="mb-0">✏️ แก้ไขข้อมูลสายพันธุ์แมว</h4>
</div>

<div class="card-body p-4">
<form action="update.php" method="post" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $data['id'] ?>">

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">ชื่อ (ไทย)</label>
<input type="text" name="name_th" class="form-control" value="<?= htmlspecialchars($data['name_th']) ?>" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">ชื่อ (อังกฤษ)</label>
<input type="text" name="name_en" class="form-control" value="<?= htmlspecialchars($data['name_en']) ?>" required>
</div>
</div>

<div class="mb-3">
<label class="form-label">คำอธิบาย</label>
<textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($data['description']) ?></textarea>
</div>

<div class="mb-3">
<label class="form-label">ลักษณะ</label>
<textarea name="characteristics" class="form-control" rows="3"><?= htmlspecialchars($data['characteristics']) ?></textarea>
</div>

<div class="mb-3">
<label class="form-label">การดูแล</label>
<textarea name="care_instructions" class="form-control" rows="3"><?= htmlspecialchars($data['care_instructions']) ?></textarea>
</div>

<div class="row">
<div class="col-md-8 mb-3">
<label class="form-label">เปลี่ยนรูป (ไม่เลือก = ใช้รูปเดิม)</label>
<input type="file" name="image" class="form-control">
<input type="hidden" name="old_image" value="<?= $data['image_url'] ?>">
</div>

<div class="col-md-4 mb-3">
<label class="form-label">สถานะ</label>
<select name="is_visible" class="form-select">
<option value="1" <?= $data['is_visible'] ? 'selected' : '' ?>>แสดง</option>
<option value="0" <?= !$data['is_visible'] ? 'selected' : '' ?>>ซ่อน</option>
</select>
</div>
</div>

<div class="d-flex gap-2">
<a href="index.php" class="btn btn-secondary w-25">ยกเลิก</a>
<button type="submit" class="btn btn-warning w-75">บันทึกการแก้ไข</button>
</div>

</form>
</div>
</div>
</div>
</body>
</html>
