<?php
// ============================================================
//  faculty.php
// ============================================================
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();

$db    = getDB();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$search = trim($_GET['q'] ?? '');
$where  = "WHERE 1=1";
$params = [];
if ($search) {
    $where  .= " AND (f.first_name LIKE ? OR f.last_name LIKE ? OR d.dept_code LIKE ?)";
    $params  = ["%$search%","%$search%","%$search%"];
}

$faculty = $db->prepare(
    "SELECT f.*, d.dept_code
     FROM faculty f
     LEFT JOIN departments d ON f.department_id = d.id
     $where ORDER BY f.created_at DESC"
);
$faculty->execute($params);
$faculty = $faculty->fetchAll();

$departments = $db->query("SELECT id, dept_code FROM departments WHERE status='active' ORDER BY dept_code")->fetchAll();

$pageTitle  = 'Faculty Management';
$activePage = 'faculty';
include 'includes/header.php';
?>

<div class="page-header">
  <div>
    <div class="page-title">Faculty Management</div>
    <div class="breadcrumb">🏠 Admin / <span>Faculty</span> / List</div>
  </div>
  <button class="btn btn-primary" onclick="openModal('modal-add-faculty')">💾 Add Faculty</button>
</div>

<?php if ($flash): ?>
  <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
<?php endif; ?>

<div class="card">
  <form method="GET" class="search-row">
    <div class="search-wrap">
      <span class="search-icon">🔍</span>
      <input type="text" name="q" class="search-input" placeholder="Search by Name or Department..." value="<?= htmlspecialchars($search) ?>">
    </div>
    <button type="submit" class="btn btn-secondary btn-sm">Search</button>
  </form>

  <div class="table-wrap">
    <table>
      <thead><tr><th>ID</th><th>Name</th><th>Department</th><th>Position</th><th>Status</th><th>Action</th></tr></thead>
      <tbody id="tbody-faculty">
        <?php if (empty($faculty)): ?>
          <tr><td colspan="6" class="no-data">No faculty found.</td></tr>
        <?php else: ?>
          <?php foreach ($faculty as $f): ?>
          <tr>
            <td><?= htmlspecialchars($f['faculty_id']) ?></td>
            <td><?= htmlspecialchars($f['first_name'].' '.$f['last_name']) ?></td>
            <td><?= htmlspecialchars($f['dept_code'] ?? '–') ?></td>
            <td><?= htmlspecialchars($f['position']) ?></td>
            <td><span class="badge badge-<?= $f['status'] ?>"><?= ucfirst($f['status']) ?></span></td>
            <td>
              <div class="action-btns">
                <button class="icon-btn btn-edit" onclick="populateEditModal('modal-edit-faculty',<?= htmlspecialchars(json_encode($f)) ?>)">✏️</button>
                <button class="icon-btn btn-del" onclick="confirmDelete('api/faculty.php?action=delete&id=<?= $f['id'] ?>','<?= htmlspecialchars($f['first_name'].' '.$f['last_name']) ?>')">🗑</button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ADD FACULTY MODAL -->
<div id="modal-add-faculty" class="modal-overlay">
  <div class="modal">
    <div class="modal-header"><div class="modal-title">Add Faculty Member</div><button class="modal-close" onclick="closeModal('modal-add-faculty')">✕</button></div>
    <div class="modal-body">
      <form id="form-add-faculty" action="api/faculty.php" method="POST">
        <input type="hidden" name="action" value="create">
        <div class="form-row">
          <div class="form-group"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" required></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Faculty ID</label><input type="text" name="faculty_id" class="form-control" placeholder="F0008" required></div>
          <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Department</label>
            <select name="department_id" class="form-control">
              <option value="">Select...</option>
              <?php foreach ($departments as $d): ?>
                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['dept_code']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Position</label>
            <select name="position" class="form-control">
              <option>Instructor</option>
              <option>Assistant Professor</option>
              <option>Associate Professor</option>
              <option>Professor</option>
            </select>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-add-faculty')">Cancel</button>
      <button class="btn btn-primary" onclick="submitForm('form-add-faculty','modal-add-faculty','Faculty member added!')">Save Faculty</button>
    </div>
  </div>
</div>

<!-- EDIT FACULTY MODAL -->
<div id="modal-edit-faculty" class="modal-overlay">
  <div class="modal">
    <div class="modal-header"><div class="modal-title">Edit Faculty</div><button class="modal-close" onclick="closeModal('modal-edit-faculty')">✕</button></div>
    <div class="modal-body">
      <form id="form-edit-faculty" action="api/faculty.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id">
        <div class="form-row">
          <div class="form-group"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" required></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Faculty ID</label><input type="text" name="faculty_id" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Department</label>
            <select name="department_id" class="form-control">
              <option value="">Select...</option>
              <?php foreach ($departments as $d): ?>
                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['dept_code']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Position</label>
            <select name="position" class="form-control">
              <option>Instructor</option>
              <option>Assistant Professor</option>
              <option>Associate Professor</option>
              <option>Professor</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-edit-faculty')">Cancel</button>
      <button class="btn btn-primary" onclick="submitForm('form-edit-faculty','modal-edit-faculty','Faculty updated!')">Update Faculty</button>
    </div>
  </div>
</div>

<div class="page-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</div>
<?php include 'includes/footer.php'; ?>