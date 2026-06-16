<?php
// api/subjects.php
require_once '../includes/config.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');
requireLogin();
$db = getDB();
$action = $_GET['action'] ?? $_POST['action'] ?? '';
try {
    switch ($action) {
        case 'create':
            $db->prepare("INSERT INTO subjects (subject_code,description,units,type,status) VALUES (?,?,?,?,?)")
               ->execute([$_POST['subject_code'],$_POST['description'],$_POST['units'],$_POST['type'],$_POST['status']]);
            echo json_encode(['success'=>true,'message'=>'Subject added.']); break;
        case 'update':
            $db->prepare("UPDATE subjects SET subject_code=?,description=?,units=?,type=?,status=? WHERE id=?")
               ->execute([$_POST['subject_code'],$_POST['description'],$_POST['units'],$_POST['type'],$_POST['status'],$_POST['id']]);
            echo json_encode(['success'=>true,'message'=>'Subject updated.']); break;
        case 'delete':
            $db->prepare("DELETE FROM subjects WHERE id=?")->execute([$_GET['id']]);
            $_SESSION['flash'] = ['type'=>'success','msg'=>'Subject deleted.'];
            header('Location: ../subjects.php'); exit;
        default: echo json_encode(['success'=>false,'message'=>'Unknown action.']);
    }
} catch (PDOException $e) { echo json_encode(['success'=>false,'message'=>$e->getMessage()]); }