<?php
// api/faculty.php
require_once '../includes/config.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');
requireLogin();
$db = getDB();
$action = $_GET['action'] ?? $_POST['action'] ?? '';
try {
    switch ($action) {
        case 'create':
            $db->prepare("INSERT INTO faculty (faculty_id,first_name,last_name,email,department_id,position) VALUES (?,?,?,?,?,?)")
               ->execute([$_POST['faculty_id'],$_POST['first_name'],$_POST['last_name'],$_POST['email'],$_POST['department_id'],$_POST['position']]);
            echo json_encode(['success'=>true,'message'=>'Faculty added.']);
            break;
        case 'update':
            $db->prepare("UPDATE faculty SET faculty_id=?,first_name=?,last_name=?,email=?,department_id=?,position=?,status=? WHERE id=?")
               ->execute([$_POST['faculty_id'],$_POST['first_name'],$_POST['last_name'],$_POST['email'],$_POST['department_id'],$_POST['position'],$_POST['status'],$_POST['id']]);
            echo json_encode(['success'=>true,'message'=>'Faculty updated.']);
            break;
        case 'delete':
            $db->prepare("DELETE FROM faculty WHERE id=?")->execute([$_GET['id']]);
            $_SESSION['flash'] = ['type'=>'success','msg'=>'Faculty deleted.'];
            header('Location: ../faculty.php'); exit;
        default:
            echo json_encode(['success'=>false,'message'=>'Unknown action.']);
    }
} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}