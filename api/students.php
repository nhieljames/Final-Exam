<?php
// ============================================================
//  api/students.php  –  JSON API for Student CRUD
// ============================================================
require_once '../includes/config.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');
requireLogin();

$db     = getDB();
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {

        // ── CREATE ──────────────────────────────────────────
        case 'create':
            $fields = ['student_id','first_name','last_name','email','course','year_level'];
            $data   = [];
            foreach ($fields as $f) $data[$f] = trim($_POST[$f] ?? '');

            if (empty($data['student_id']) || empty($data['first_name']) || empty($data['last_name'])) {
                echo json_encode(['success'=>false,'message'=>'Required fields are missing.']);
                exit;
            }

            $stmt = $db->prepare(
                "INSERT INTO students (student_id,first_name,last_name,email,course,year_level)
                 VALUES (:student_id,:first_name,:last_name,:email,:course,:year_level)"
            );
            $stmt->execute($data);
            echo json_encode(['success'=>true,'message'=>'Student added successfully.']);
            break;

        // ── UPDATE ──────────────────────────────────────────
        case 'update':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) { echo json_encode(['success'=>false,'message'=>'Invalid ID.']); exit; }

            $stmt = $db->prepare(
                "UPDATE students SET student_id=?,first_name=?,last_name=?,email=?,course=?,year_level=?,status=?
                 WHERE id=?"
            );
            $stmt->execute([
                trim($_POST['student_id']  ?? ''),
                trim($_POST['first_name']  ?? ''),
                trim($_POST['last_name']   ?? ''),
                trim($_POST['email']       ?? ''),
                trim($_POST['course']      ?? ''),
                trim($_POST['year_level']  ?? ''),
                trim($_POST['status']      ?? 'active'),
                $id,
            ]);
            echo json_encode(['success'=>true,'message'=>'Student updated.']);
            break;

        // ── DELETE (redirect) ────────────────────────────────
        case 'delete':
            $id = (int)($_GET['id'] ?? 0);
            if ($id) {
                $db->prepare("DELETE FROM students WHERE id=?")->execute([$id]);
                $_SESSION['flash'] = ['type'=>'success','msg'=>'Student deleted.'];
            }
            header('Location: ../students.php');
            exit;

        default:
            echo json_encode(['success'=>false,'message'=>'Unknown action.']);
    }
} catch (PDOException $e) {
    $msg = str_contains($e->getMessage(), 'Duplicate entry')
         ? 'Student ID or email already exists.'
         : 'Database error: ' . $e->getMessage();
    echo json_encode(['success'=>false,'message'=>$msg]);
}