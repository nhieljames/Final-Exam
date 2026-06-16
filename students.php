<?php
// ============================================================
//  students.php
// ============================================================
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();

$db      = getDB();
$flash   = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// ── Pagination ──
$perPage = 10;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

$search  = trim($_GET['q'] ?? '');
$course  = $_GET['course'] ?? '';
$year    = $_GET['year']   ?? '';

$where  = "WHERE 1=1";
$params = [];
if ($search) { $where .= " AND (student_id LIKE ? OR first_name LIKE ? OR last_name LIKE ?)"; $params = array_merge($params, ["%$search%","%$search%","%$search%"]); }
if ($course) { $where .= " AND course = ?"; $params[] = $course; }
if ($year)   { $where .= " AND year_level = ?"; $params[] = $year; }

$total = $db->prepare("SELECT COUNT(*) FROM students $where");
$total->execute($params);
$totalRows  = $total->fetchColumn();
$totalPages = ceil($totalRows / $perPage);

$stmt = $db->prepare("SELECT * FROM students $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$students = $stmt->fetchAll();

$pageTitle  = 'Student Management';
$activePage = 'students';
include 'includes/header.php';
?>

<!-- Page header -->
<div class="page-header">
  <div>
    <div class="page-title">Student Management</div>
    <div class="breadcrumb">🏠 Admin / <span>Student</span> / List</div>
  </div>
  <button class="btn btn-primary" onclick="openModal('modal-add-student')">+ Add Student</button>
</div>

<!-- Flash message -->
<?php if ($flash): ?>
  <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['msg']) ?></div>
<?php endif; ?>

<div class="card">
  <!-- Filters -->
  <form method="GET" class="search-row">
    <div class="search-wrap">
      <span class="search-icon">🔍</span>
      <input id="search-students" type="text" name="q" class="search-input"
             placeholder="Search by ID, Name or Course..."
             value="<?= htmlspecialchars($search) ?>">
    </div>
    <select name="course" class="filter-select" onchange="this.form.submit()">
      <option value="">All Courses</option>
      <?php foreach (['BSIT','BSA','BEED','BSHM','BSCRIM','BSBA'] as $c): ?>
        <option value="<?= $c ?>" <?= $course===$c?'selected':'' ?>><?= $c ?></option>
      <?php endforeach; ?>
    </select>
    <select name="year" class="filter-select" onchange="this.form.submit()">
      <option value="">All Years</option>
      <?php foreach (['1st Year','2nd Year','3rd Year','4th Year'] as $y): ?>
        <option value="<?= $y ?>" <?= $year===$y?'selected':'' ?>><?= $y ?></option>
      <?php endforeach; ?>
    </select>
  </form>

  <!-- Table -->
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID Number</th><th>Name</th><th>Course</th><th>Year Level</th><th>Status</th><th>Action</th></tr>
      </thead>
      <tbody id="tbody-students">
        <?php if (empty($students)): ?>
          <tr><td colspan="6" class="no-data">No students found.</td></tr>
        <?php else: ?>
          <?php foreach ($students as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s['student_id']) ?></td>
            <td><?= htmlspecialchars($s['last_name'].', '.$s['first_name']) ?></td>
            <td><?= htmlspecialchars($s['course']) ?></td>
            <td><?= htmlspecialchars($s['year_level']) ?></td>
            <td><span class="badge badge-<?= $s['status'] ?>"><?= ucfirst($s['status']) ?></span></td>
            <td>
              <div class="action-btns">
                <button class="icon-btn btn-view" title="View"
                  onclick="populateEditModal('modal-view-student',<?= htmlspecialchars(json_encode($s)) ?>)">👁</button>
                <button class="icon-btn btn-edit" title="Edit"
                  onclick="populateEditModal('modal-edit-student',<?= htmlspecialchars(json_encode($s)) ?>)">✏️</button>
                <button class="icon-btn btn-del" title="Delete"
                  onclick="confirmDelete('api/students.php?action=delete&id=<?= $s['id'] ?>','<?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?>')">🗑</button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="pagination">
    <div class="pagination-info" id="pagination-info">
      Showing <?= min($offset+1, $totalRows) ?>–<?= min($offset+$perPage, $totalRows) ?> of <?= number_format($totalRows) ?> entries
    </div>
    <div class="page-nums">
      <?php if ($page > 1): ?><a class="page-num" href="?page=<?= $page-1 ?>&q=<?= urlencode($search) ?>&course=<?= urlencode($course) ?>&year=<?= urlencode($year) ?>">‹</a><?php endif; ?>
      <?php for ($p = max(1,$page-2); $p <= min($totalPages,$page+2); $p++): ?>
        <a class="page-num <?= $p===$page?'active':'' ?>" href="?page=<?= $p ?>&q=<?= urlencode($search) ?>&course=<?= urlencode($course) ?>&year=<?= urlencode($year) ?>"><?= $p ?></a>
      <?php endfor; ?>
      <?php if ($page < $totalPages): ?><a class="page-num" href="?page=<?= $page+1 ?>&q=<?= urlencode($search) ?>&course=<?= urlencode($course) ?>&year=<?= urlencode($year) ?>">›</a><?php endif; ?>
    </div>
  </div>
</div>

<!-- ── ADD STUDENT MODAL ── -->
<div id="modal-add-student" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Add New Student</div>
      <button class="modal-close" onclick="closeModal('modal-add-student')">✕</button>
    </div>
    <div class="modal-body">
      <form id="form-add-student" action="api/students.php" method="POST">
        <input type="hidden" name="action" value="create">
        <div class="form-row">
          <div class="form-group"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" placeholder="Juan" required></div>
          <div class="form-group"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" placeholder="Dela Cruz" required></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Student ID</label><input type="text" name="student_id" class="form-control" placeholder="20241009" required></div>
          <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" placeholder="juan@esti.edu"></div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Course</label>
            <select name="course" class="form-control" required>
              <option value="">Select...</option>
              <?php foreach (['BSIT','BSA','BEED','BSHM','BSCRIM','BSBA'] as $c): ?>
                <option><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Year Level</label>
            <select name="year_level" class="form-control" required>
              <?php foreach (['1st Year','2nd Year','3rd Year','4th Year'] as $y): ?>
                <option><?= $y ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-add-student')">Cancel</button>
      <button class="btn btn-primary" onclick="submitForm('form-add-student','modal-add-student','Student added successfully!')">Save Student</button>
    </div>
  </div>
</div>

<!-- ── EDIT STUDENT MODAL ── -->
<div id="modal-edit-student" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">Edit Student</div>
      <button class="modal-close" onclick="closeModal('modal-edit-student')">✕</button>
    </div>
    <div class="modal-body">
      <form id="form-edit-student" action="api/students.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" id="edit-id">
        <div class="form-row">
          <div class="form-group"><label class="form-label">First Name</label><input type="text" name="first_name" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Last Name</label><input type="text" name="last_name" class="form-control" required></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Student ID</label><input type="text" name="student_id" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Course</label>
            <select name="course" class="form-control" required>
              <?php foreach (['BSIT','BSA','BEED','BSHM','BSCRIM','BSBA'] as $c): ?>
                <option><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Year Level</label>
            <select name="year_level" class="form-control">
              <?php foreach (['1st Year','2nd Year','3rd Year','4th Year'] as $y): ?>
                <option><?= $y ?></option>
              <?php endforeach; ?>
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
      <button class="btn btn-secondary" onclick="closeModal('modal-edit-student')">Cancel</button>
      <button class="btn btn-primary" onclick="submitForm('form-edit-student','modal-edit-student','Student updated!')">Update Student</button>
    </div>
  </div>
</div>

<div class="page-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</div>

<?php include 'includes/footer.php'; ?>