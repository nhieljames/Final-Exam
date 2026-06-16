<?php
// api/classes.php
require_once '../includes/config.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');
requireLogin();
$db = getDB();
$action = $_GET['action'] ?? $_POST['action'] ?? '';
try {
    switch ($action) {
        case 'create':
            $db->prepare("INSERT INTO class_sections (class_name,section,course,year_level,adviser_id) VALUES (?,?,?,?,?)")
               ->execute([$_POST['class_name'],$_POST['section'],$_POST['course'],$_POST['year_level'],($_POST['adviser_id'] ?: null)]);
            echo json_encode(['success'=>true,'message'=>'Class added.']); break;
        case 'update':
            $db->prepare("UPDATE class_sections SET class_name=?,section=?,course=?,year_level=?,adviser_id=?,status=? WHERE id=?")
               ->execute([$_POST['class_name'],$_POST['section'],$_POST['course'],$_POST['year_level'],($_POST['adviser_id'] ?: null),$_POST['status'],$_POST['id']]);
            echo json_encode(['success'=>true,'message'=>'Class updated.']); break;
        case 'delete':
            $db->prepare("DELETE FROM class_sections WHERE id=?")->execute([$_GET['id']]);
            $_SESSION['flash'] = ['type'=>'success','msg'=>'Class deleted.'];
            header('Location: ../classes.php'); exit;
        default: echo json_encode(['success'=>false,'message'=>'Unknown action.']);
    }
} catch (PDOException $e) { echo json_encode(['success'=>false,'message'=>$e->getMessage()]); } 