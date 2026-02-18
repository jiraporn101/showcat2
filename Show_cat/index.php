<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "db_connect.php";
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>คลังข้อมูลสายพันธุ์แมว (Admin)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Sarabun', sans-serif; }
        .cat-card { border-radius: 16px; overflow: hidden; height: 100%; display: flex; flex-direction: column; border: none; }
        .cat-img { height: 220px; object-fit: cover; background-color: #eee; }
        .card-body { padding: 1rem; display: flex; flex-direction: column; }
        .card-content { flex-grow: 1; }
        .text-limit { 
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;  
            overflow: hidden;
            min-height: 40px;
        }
        .badge-visible { background-color: #d1e7dd; color: #0f5132; }
        .badge-hidden { background-color: #f8d7da; color: #842029; }
    </style>
</head>
<body>
<div class="container my-5">
    <div class="d-flex justify-content-between mb-4">
        <h2 class="fw-bold">🐾 จัดการข้อมูลสายพันธุ์แมว</h2>
        <a href="form.php" class="btn btn-success rounded-pill">
            <i class="bi bi-plus-circle"></i> เพิ่มสายพันธุ์
        </a>
    </div>

    <div class="row g-3">
        <?php
        $res = $conn->query("SELECT * FROM catbreeds ORDER BY id DESC");
        if ($res && $res->num_rows > 0):
            while ($row = $res->fetch_assoc()):
                $id = $row['id'];
                // ดึงชื่อไฟล์และลบช่องว่าง
                $imgFile = trim($row['image_url'] ?? '');
                $imgPath = "uploads/" . $imgFile;
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card cat-card shadow-sm">
                
                <?php if (!empty($imgFile)): ?>
                    <img src="<?= htmlspecialchars($imgPath) ?>" class="cat-img w-100" alt="cat image" 
                         onerror="this.src='https://placehold.co/600x400?text=Image+Not+Found';">
                <?php else: ?>
                    <div class="bg-light d-flex justify-content-center align-items-center" style="height:220px;">
                        <div class="text-center text-muted">
                            <i class="bi bi-image" style="font-size: 2rem;"></i><br>
                            ไม่มีรูปภาพในระบบ
                        </div>
                    </div>
                <?php endif; ?>

                <div class="card-body">
                    <div class="card-content">
                        <h5 class="fw-bold text-dark"><?= htmlspecialchars($row['name_th']) ?></h5>
                        <small class="text-muted"><em><?= htmlspecialchars($row['name_en']) ?></em></small><br>
                        
                        <span class="badge rounded-pill <?= $row['is_visible'] ? 'badge-visible' : 'badge-hidden' ?> mt-2">
                            <?= $row['is_visible'] ? 'กำลังแสดงผล' : 'ซ่อนจากหน้าหลัก' ?>
                        </span>
                        
                        <hr>
                        <strong>คำอธิบายย่อ:</strong>
                        <div class="text-limit text-muted small">
                            <?= nl2br(htmlspecialchars($row['description'] ?? '-')) ?>
                        </div>
                        
                        <div class="collapse mt-2" id="detail<?= $id ?>">
                            <div class="p-2 bg-light rounded border-start border-4 border-success">
                                <strong>ลักษณะ:</strong>
                                <p class="small text-muted mb-2"><?= nl2br(htmlspecialchars($row['characteristics'] ?? '-')) ?></p>
                                <strong>การดูแล:</strong>
                                <p class="small text-muted mb-0"><?= nl2br(htmlspecialchars($row['care_instructions'] ?? '-')) ?></p>
                            </div>
                        </div>

                        <button class="btn btn-link p-0 mt-2 small text-decoration-none" onclick="toggleDetail(<?= $id ?>, this)">
                            <i class="bi bi-chevron-down"></i> ดูเพิ่มเติม
                        </button>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <a href="edit.php?id=<?= $id ?>" class="btn btn-warning btn-sm flex-fill fw-bold">
                            <i class="bi bi-pencil-square"></i> แก้ไข
                        </a>
                        <button class="btn btn-danger btn-sm flex-fill fw-bold" onclick="openDeleteModal(<?= $id ?>)">
                            <i class="bi bi-trash"></i> ลบ
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
            <div class="col-12 text-center text-muted py-5 border rounded bg-white shadow-sm">
                <i class="bi bi-folder-x" style="font-size: 3rem;"></i><br>
                <h4 class="mt-2">ยังไม่มีข้อมูลในระบบ</h4>
                <p>ลองกดปุ่ม "เพิ่มสายพันธุ์" ด้านบนเพื่อเริ่มสร้างข้อมูล</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-body p-4 text-center">
                <div class="text-danger mb-3">
                    <i class="bi bi-exclamation-triangle-fill" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold">ยืนยันการลบข้อมูล?</h5>
                <p class="text-muted">หากลบแล้ว ข้อมูลและไฟล์รูปภาพจะไม่สามารถกู้คืนได้</p>
                <div class="d-flex gap-2 justify-content-center mt-4">
                    <button class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">ยกเลิก</button>
                    <a id="confirmDeleteBtn" href="#" class="btn btn-danger px-4 rounded-pill">ยืนยันการลบ</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openDeleteModal(id) {
    document.getElementById('confirmDeleteBtn').href = "delete.php?id=" + id;
    const myModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    myModal.show();
}

function toggleDetail(id, btn) {
    const detail = document.getElementById('detail' + id);
    const isShown = detail.classList.contains('show');
    
    if (isShown) {
        new bootstrap.Collapse(detail).hide();
        btn.innerHTML = '<i class="bi bi-chevron-down"></i> ดูเพิ่มเติม';
    } else {
        new bootstrap.Collapse(detail).show();
        btn.innerHTML = '<i class="bi bi-chevron-up"></i> ย่อกลับ';
    }
}
</script>
</body>
</html>