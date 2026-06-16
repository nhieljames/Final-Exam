<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();
$db = getDB();
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$departments = $db->query("SELECT * FROM departments ORDER BY dept_code")->fetchAll();
$pageTitle = 'Department Management'; $activePage = 'departments';
include 'includes/header.php';
?>
<div class="page-header">
  <div><div class="page-title">Department Management</div><div class="breadcrumb">🏠 Admin / <span>Department</span> / List</div></div>
  <button class="btn btn-primary" onclick="openModal('modal-add-dept')">💾 Add Department</button>
</div>
<?php if ($flash): ?><div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div><?php endif; ?>
<div class="card">
  <div class="table-wrap">
    <table>
      <thead><tr><th>Department Code</th><th>Department Name</th><th>Chairperson</th><th>Status</th><th>Action</th></tr></thead>
      <tbody id="tbody-departments">
        <?php foreach ($departments as $d): ?>
        <tr>
          <td><?= htmlspecialchars($d['dept_code']) ?></td>
          <td><?= htmlspecialchars($d['dept_name']) ?></td>
          <td><?= htmlspecialchars($d['chairperson']) ?></td>
          <td><span class="badge badge-<?= $d['status'] ?>"><?= ucfirst($d['status']) ?></span></td>
          <td><div class="action-btns">
            <button class="icon-btn btn-edit" onclick="populateEditModal('modal-edit-dept',<?= htmlspecialchars(json_encode($d)) ?>)">✏️</button>
            <button class="icon-btn btn-del" onclick="confirmDelete('api/departments.php?action=delete&id=<?= $d['id'] ?>','<?= htmlspecialchars($d['dept_code']) ?>')">🗑</button>
          </div></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<!-- ADD -->
<div id="modal-add-dept" class="modal-overlay"><div class="modal">
  <div class="modal-header"><div class="modal-title">Add Department</div><button class="modal-close" onclick="closeModal('modal-add-dept')">✕</button></div>
  <div class="modal-body">
    <form id="form-add-dept" action="api/departments.php" method="POST">
      <input type="hidden" name="action" value="create">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Dept. Code</label><input type="text" name="dept_code" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Department Name</label><input type="text" name="dept_name" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Chairperson</label><input type="text" name="chairperson" class="form-control"></div>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" onclick="closeModal('modal-add-dept')">Cancel</button>
    <button class="btn btn-primary" onclick="submitForm('form-add-dept','modal-add-dept','Department added!')">Save</button>
  </div>
</div></div>
<!-- EDIT -->
<div id="modal-edit-dept" class="modal-overlay"><div class="modal">
  <div class="modal-header"><div class="modal-title">Edit Department</div><button class="modal-close" onclick="closeModal('modal-edit-dept')">✕</button></div>
  <div class="modal-body">
    <form id="form-edit-dept" action="api/departments.php" method="POST">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="id">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Dept. Code</label><input type="text" name="dept_code" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Department Name</label><input type="text" name="dept_name" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Chairperson</label><input type="text" name="chairperson" class="form-control"></div>
    </form>
  </div>
  <div class="modal-footer">
    <button class="btn btn-secondary" onclick="closeModal('modal-edit-dept')">Cancel</button>
    <button class="btn btn-primary" onclick="submitForm('form-edit-dept','modal-edit-dept','Department updated!')">Update</button>
  </div>
</div></div>
<div class="page-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</div>
<?php include 'includes/footer.php'; ?>