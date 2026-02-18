<?php
require_once "db_connect.php";

$sql = "SELECT * FROM catbreeds 
        WHERE is_visible = 1 
        ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>คลังสายพันธุ์แมว</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
<style>
    body { background-color: #f5f7f9; font-family: 'Sarabun', sans-serif; }
    .cat-card { border-radius: 18px; overflow: hidden; height: 100%; border: none; transition: 0.3s; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .cat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    .cat-img { height: 220px; object-fit: cover; background-color: #eee; }
    .text-limit { 
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;  
        overflow: hidden;
        height: 72px; 
    }
    .text-primary { color: #5f9ea0 !important; }
</style>
</head>
<body>
<div class="container my-5">
    <h2 class="fw-bold text-center mb-5">🐾 คลังข้อมูลสายพันธุ์แมว</h2>
    <div class="row g-4">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php
                // ดึงชื่อไฟล์และลบช่องว่างออก
                $imgName = trim($row['image_url'] ?? ''); 
                $imgPath = "uploads/" . $imgName;
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card cat-card">
                        
                        <?php if (!empty($imgName)): ?>
                            <img src="<?= htmlspecialchars($imgPath) ?>" 
                                 class="cat-img w-100" 
                                 alt="<?= htmlspecialchars($row['name_th']) ?>"
                                 onerror="this.onerror=null; this.src='https://placehold.co/600x400?text=Image+Not+Found';">
                        <?php else: ?>
                            <div class="bg-light d-flex justify-content-center align-items-center" style="height:220px;">
                                <div class="text-center text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-image mb-2" viewBox="0 0 16 16">
                                        <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                        <path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z"/>
                                    </svg><br>
                                    ไม่มีรูปภาพ
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="fw-bold text-primary"><?= htmlspecialchars($row['name_th']) ?></h5>
                            <small class="text-muted"><em><?= htmlspecialchars($row['name_en']) ?></em></small>
                            <hr>
                            <p class="mb-1"><strong>คำอธิบาย:</strong></p>
                            <div class="text-limit text-secondary mb-3 small">
                                <?= nl2br(htmlspecialchars($row['description'] ?? '-')) ?>
                            </div>
                            <p class="mb-1"><strong>ลักษณะเด่น:</strong></p>
                            <div class="text-limit text-secondary small">
                                <?= nl2br(htmlspecialchars($row['characteristics'] ?? '-')) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted py-5">
                <h4>ยังไม่มีข้อมูลสายพันธุ์แมวในขณะนี้</h4>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>