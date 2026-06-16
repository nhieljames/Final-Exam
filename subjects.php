<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();
$db = getDB();
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$subjects = $db->query("SELECT * FROM subjects ORDER BY subject_code")->fetchAll();
$pageTitle = 'Subject Management'; $activePage = 'subjects';
include 'includes/header.php';
?>
<div class="page-header">
  <div><div class="page-title">Subject Management</div><div class="breadcrumb">🏠 Admin / <span>Subject</span> / List</div></div>
  <button class="btn btn-primary" onclick="openModal('modal-add-subject')">+ Add Subject</button>
</div>
<?php if ($flash): ?><div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div><?php endif; ?>
<div class="card">
  <div class="search-row">
    <div class="search-wrap"><span class="search-icon">🔍</span><input id="search-subjects" type="text" class="search-input" placeholder="Search by Subject Code or Description..."></div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Subject Code</th><th>Subject Description</th><th>Units</th><th>Type</th><th>Status</th><th>Action</th></tr></thead>
      <tbody id="tbody-subjects">
        <?php foreach ($subjects as $s): ?>
        <tr>
          <td><?= htmlspecialchars($s['subject_code']) ?></td>
          <td><?= htmlspecialchars($s['description']) ?></td>
          <td><?= $s['units'] ?></td>
          <td><?= htmlspecialchars($s['type']) ?></td>
          <td><span class="badge badge-<?= $s['status'] ?>"><?= ucfirst($s['status']) ?></span></td>
          <td><div class="action-btns">
            <button class="icon-btn btn-edit" onclick="populateEditModal('modal-edit-subject',<?= htmlspecialchars(json_encode($s)) ?>)">✏️</button>
            <button class="icon-btn btn-del" onclick="confirmDelete('api/subjects.php?action=delete&id=<?= $s['id'] ?>','<?= htmlspecialchars($s['subject_code']) ?>')">🗑</button>
          </div></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<!-- ADD MODAL -->
<div id="modal-add-subject" class="modal-overlay"><div class="modal">
  <div class="modal-header"><div class="modal-title">Add New Subject</div><button class="modal-close" onclick="closeModal('modal-add-subject')">✕</button></div>
  <div class="modal-body">
    <form id="form-add-subject" action="api/subjects.php" method="POST">
      <input type="hidden" name="action" value="create">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Subject Code</label><input type="text" name="subject_code" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Units</label><input type="number" name="units" class="form-control" value="3" min="1" max="6" required></div>
      </div>
      <div class="form-group"><label class="form-label">Description</label><input type="text" name="description" class="form-control" required></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Type</label><select name="type" class="form-control"><option>Major</option><option>GE</option><option>PE</option><option>Elective</option></select></div>
        <div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
      </div>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" onclick="closeModal('modal-add-subject')">Cancel</button>
    <button class="btn btn-primary" onclick="submitForm('form-add-subject','modal-add-subject','Subject added!')">Save Subject</button>
  </div>
</div></div>
<!-- EDIT MODAL -->
<div id="modal-edit-subject" class="modal-overlay"><div class="modal">
  <div class="modal-header"><div class="modal-title">Edit Subject</div><button class="modal-close" onclick="closeModal('modal-edit-subject')">✕</button></div>
  <div class="modal-body">
    <form id="form-edit-subject" action="api/subjects.php" method="POST">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="id">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Subject Code</label><input type="text" name="subject_code" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Units</label><input type="number" name="units" class="form-control" min="1" max="6" required></div>
      </div>
      <div class="form-group"><label class="form-label">Description</label><input type="text" name="description" class="form-control" required></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Type</label><select name="type" class="form-control"><option>Major</option><option>GE</option><option>PE</option><option>Elective</option></select></div>
        <div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
      </div>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" onclick="closeModal('modal-edit-subject')">Cancel</button>
    <button class="btn btn-primary" onclick="submitForm('form-edit-subject','modal-edit-subject','Subject updated!')">Update Subject</button>
  </div>
</div></div>
<div class="page-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</div>
<?php include 'includes/footer.php'; ?>