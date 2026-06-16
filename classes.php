<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();
$db = getDB();
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$classes = $db->query(
  "SELECT cs.*, CONCAT(f.first_name,' ',f.last_name) AS adviser_name
   FROM class_sections cs
   LEFT JOIN faculty f ON cs.adviser_id = f.id
   ORDER BY cs.class_name, cs.section"
)->fetchAll();
$faculty = $db->query("SELECT id, CONCAT(first_name,' ',last_name) AS full_name FROM faculty WHERE status='active' ORDER BY first_name")->fetchAll();
$pageTitle = 'Class and Section Management'; $activePage = 'classes';
include 'includes/header.php';
?>
<div class="page-header">
  <div><div class="page-title">Class and Section</div><div class="breadcrumb">🏠 Admin / <span>Class & Section</span> / List</div></div>
  <button class="btn btn-primary" onclick="openModal('modal-add-class')">+ Add Class/Section</button>
</div>
<?php if ($flash): ?><div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div><?php endif; ?>
<div class="card">
  <div class="search-row">
    <div class="search-wrap"><span class="search-icon">🔍</span><input id="search-classes" type="text" class="search-input" placeholder="Search by Class or Section..."></div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Class</th><th>Section</th><th>Course</th><th>Year Level</th><th>Adviser</th><th>Action</th></tr></thead>
      <tbody id="tbody-classes">
        <?php foreach ($classes as $c): ?>
        <tr>
          <td><?= htmlspecialchars($c['class_name']) ?></td>
          <td><?= htmlspecialchars($c['section']) ?></td>
          <td><?= htmlspecialchars($c['course']) ?></td>
          <td><?= htmlspecialchars($c['year_level']) ?></td>
          <td><?= htmlspecialchars($c['adviser_name'] ?? '–') ?></td>
          <td><div class="action-btns">
            <button class="icon-btn btn-edit" onclick="populateEditModal('modal-edit-class',<?= htmlspecialchars(json_encode($c)) ?>)">✏️</button>
            <button class="icon-btn btn-del" onclick="confirmDelete('api/classes.php?action=delete&id=<?= $c['id'] ?>','<?= htmlspecialchars($c['class_name'].' '.$c['section']) ?>')">🗑</button>
          </div></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<!-- ADD -->
<div id="modal-add-class" class="modal-overlay"><div class="modal">
  <div class="modal-header"><div class="modal-title">Add Class / Section</div><button class="modal-close" onclick="closeModal('modal-add-class')">✕</button></div>
  <div class="modal-body">
    <form id="form-add-class" action="api/classes.php" method="POST">
      <input type="hidden" name="action" value="create">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Class Name</label><input type="text" name="class_name" class="form-control" placeholder="BSIT" required></div>
        <div class="form-group"><label class="form-label">Section</label><input type="text" name="section" class="form-control" placeholder="4A" required></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Course</label><select name="course" class="form-control"><option>BSIT</option><option>BSA</option><option>BEED</option><option>BSHM</option></select></div>
        <div class="form-group"><label class="form-label">Year Level</label><select name="year_level" class="form-control"><option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Adviser</label><select name="adviser_id" class="form-control"><option value="">Select Adviser</option><?php foreach ($faculty as $f): ?><option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['full_name']) ?></option><?php endforeach; ?></select></div>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" onclick="closeModal('modal-add-class')">Cancel</button>
    <button class="btn btn-primary" onclick="submitForm('form-add-class','modal-add-class','Class added!')">Save Class</button>
  </div>
</div></div>
<!-- EDIT -->
<div id="modal-edit-class" class="modal-overlay"><div class="modal">
  <div class="modal-header"><div class="modal-title">Edit Class</div><button class="modal-close" onclick="closeModal('modal-edit-class')">✕</button></div>
  <div class="modal-body">
    <form id="form-edit-class" action="api/classes.php" method="POST">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="id">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Class Name</label><input type="text" name="class_name" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Section</label><input type="text" name="section" class="form-control" required></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Course</label><select name="course" class="form-control"><option>BSIT</option><option>BSA</option><option>BEED</option></select></div>
        <div class="form-group"><label class="form-label">Year Level</label><select name="year_level" class="form-control"><option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Adviser</label><select name="adviser_id" class="form-control"><option value="">Select Adviser</option><?php foreach ($faculty as $f): ?><option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['full_name']) ?></option><?php endforeach; ?></select></div>
      <div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" onclick="closeModal('modal-edit-class')">Cancel</button>
    <button class="btn btn-primary" onclick="submitForm('form-edit-class','modal-edit-class','Class updated!')">Update Class</button>
  </div>
</div></div>
<div class="page-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</div>
<?php include 'includes/footer.php'; ?>