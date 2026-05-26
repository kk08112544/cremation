<?php
header('Content-Type: application/json');


/* ตรวจสอบไฟล์ PDF ว่าถูกส่งมาหรือไม่ */
if(!isset($_FILES['pdf'])){
    echo json_encode(['success'=>false, 'message'=>'No file uploaded']);
    exit;
}

/* path จริงบน server */
$uploadDir = __DIR__ . '/../../../../save/'; // ปรับ path ให้ถูกต้อง

if(!is_dir($uploadDir)){
    mkdir($uploadDir, 0777, true); // สร้างโฟลเดอร์ถ้ายังไม่มี
}

$filename = basename($_FILES['pdf']['name']);
$targetFile = $uploadDir . $filename;

if(move_uploaded_file($_FILES['pdf']['tmp_name'], $targetFile)){
    echo json_encode(['success'=>true, 'path'=>'/cremation/save/' . $filename]);
} else {
    $error = error_get_last();
    echo json_encode([
        'success'=>false, 
        'message'=>'บันทึกไฟล์ล้มเหลว', 
        'error'=> $error
    ]);
}
?>