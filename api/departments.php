<?php
// api/departments.php
require_once '../includes/config.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');
requireLogin();
$db = getDB();
$action = $_GET['action'] ?? $_POST['action'] ?? '';
try {
    switch ($action) {
        case 'create':
            $db->prepare("INSERT INTO departments (dept_code,dept_name,chairperson,status) VALUES (?,?,?,?)")
               ->execute([$_POST['dept_code'],$_POST['dept_name'],$_POST['chairperson'],$_POST['status']]);
            echo json_encode(['success'=>true,'message'=>'Department added.']); break;
        case 'update':
            $db->prepare("UPDATE departments SET dept_code=?,dept_name=?,chairperson=?,status=? WHERE id=?")
               ->execute([$_POST['dept_code'],$_POST['dept_name'],$_POST['chairperson'],$_POST['status'],$_POST['id']]);
            echo json_encode(['success'=>true,'message'=>'Department updated.']); break;
        case 'delete':
            $db->prepare("DELETE FROM departments WHERE id=?")->execute([$_GET['id']]);
            $_SESSION['flash'] = ['type'=>'success','msg'=>'Department deleted.'];
            header('Location: ../departments.php'); exit;
        default: echo json_encode(['success'=>false,'message'=>'Unknown action.']);
    }
} catch (PDOException $e) { echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }