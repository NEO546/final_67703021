<?php
require_once '../config/db.php';

$action = $_POST['action'] ?? '';

// 1. เพิ่มข้อมูล (Create)
if ($action == 'insert') {
    $sql = "INSERT INTO members (member_id, fullname, faculty) VALUES (:member_id, :fullname, :faculty)";
    $stmt = $conn->prepare($sql);
    if($stmt->execute([
        'member_id' => $_POST['member_id'], 
        'fullname' => $_POST['fullname'], 
        'faculty' => $_POST['faculty']
    ])) {
        echo json_encode(['status' => 'success']);
    }
}

// 2. ดึงข้อมูลมาแสดงตอนแก้ไข
if ($action == 'get_member') {
    $stmt = $conn->prepare("SELECT * FROM members WHERE id = :id");
    $stmt->execute(['id' => $_POST['id']]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
}

// 3. บันทึกการแก้ไข (Update)
if ($action == 'update') {
    $sql = "UPDATE members SET member_id = :member_id, fullname = :fullname, faculty = :faculty WHERE id = :id";
    $stmt = $conn->prepare($sql);
    if($stmt->execute([
        'member_id' => $_POST['member_id'], 
        'fullname' => $_POST['fullname'], 
        'faculty' => $_POST['faculty'], 
        'id' => $_POST['edit_id']
    ])) {
        echo json_encode(['status' => 'success']);
    }
}

// 4. ลบข้อมูล (Delete) - มีการยืนยันผ่านหน้าเว็บ
if ($action == 'delete') {
    $sql = "DELETE FROM members WHERE id = :id";
    $stmt = $conn->prepare($sql);
    if($stmt->execute(['id' => $_POST['id']])) {
        echo json_encode(['status' => 'success']);
    }
}
?>