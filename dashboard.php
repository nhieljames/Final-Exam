<?php
// ============================================================
//  dashboard.php
// ============================================================
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();

$db = getDB();

// ── Stats ──
$stats = [
  'students'    => $db->query("SELECT COUNT(*) FROM students   WHERE status='active'")->fetchColumn(),
  'subjects'    => $db->query("SELECT COUNT(*) FROM subjects   WHERE status='active'")->fetchColumn(),
  'classes'     => $db->query("SELECT COUNT(*) FROM class_sections WHERE status='active'")->fetchColumn(),
  'departments' => $db->query("SELECT COUNT(*) FROM departments WHERE status='active'")->fetchColumn(),
  'faculty'     => $db->query("SELECT COUNT(*) FROM faculty    WHERE status='active'")->fetchColumn(),
];

// ── Recent students ──
$recentStudents = $db->query(
  "SELECT student_id, CONCAT(first_name,' ',last_name) AS name, course, year_level, status
   FROM students ORDER BY created_at DESC LIMIT 5"
)->fetchAll();

// ── Grade distribution ──
$gradeDist = [
  ['label'=>'Excellent (90-100)',  'count'=>210, 'pct'=>16.9, 'color'=>'#1a4731'],
  ['label'=>'Very Good (80-89)',   'count'=>345, 'pct'=>27.7, 'color'=>'#3b82f6'],
  ['label'=>'Good (70-79)',        'count'=>410, 'pct'=>32.9, 'color'=>'#eab308'],
  ['label'=>'Satisfactory (60-69)','count'=>210, 'pct'=>16.9, 'color'=>'#f97316'],
  ['label'=>'Below 60',            'count'=>70,  'pct'=>5.6,  'color'=>'#ef4444'],
];

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
include 'includes/header.php';
?>

<style>
/* ── Dashboard styles ── */
.welcome-label {
  font-size: 11px; font-weight: 700; color: var(--gray-400);
  text-transform: uppercase; letter-spacing: .8px; margin-bottom: 4px;
}
.welcome-heading {
  font-size: 20px; font-weight: 700; color: var(--gray-700); margin-bottom: 22px;
}
.welcome-heading span { color: var(--green-accent); }

/* Stat grid */
.stat-grid {
  display: grid; grid-template-columns: repeat(5,1fr); gap: 14px; margin-bottom: 22px;
}
.stat-card {
  background: white; border-radius: 12px; border: 1px solid var(--gray-200);
  padding: 18px 16px; display: flex; align-items: center; gap: 14px;
  transition: box-shadow .2s, transform .2s;
}
.stat-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.09); transform: translateY(-2px); }
.stat-icon {
  width: 48px; height: 48px; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 22px; flex-shrink: 0;
}
.icon-green  { background: #d1fae5; }
.icon-blue   { background: #dbeafe; }
.icon-purple { background: #ede9fe; }
.icon-orange { background: #ffedd5; }
.icon-teal   { background: #ccfbf1; }
.stat-num   { font-size: 28px; font-weight: 900; color: var(--gray-900); line-height: 1; }
.stat-label { font-size: 11px; color: var(--gray-400); margin-top: 4px; }

/* Two-col row for charts */
.dash-charts {
  display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px;
}
.chart-card {
  background: white; border-radius: 12px; border: 1px solid var(--gray-200); padding: 20px;
}
.chart-card-header {
  display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;
}
.chart-card-title {
  font-size: 14px; font-weight: 700; color: var(--gray-700);
  display: flex; align-items: center; gap: 7px;
}
.chart-card-title .title-icon { color: var(--green-accent); font-size: 15px; }
.chart-year-sel {
  border: 1.5px solid var(--gray-200); border-radius: 6px;
  padding: 4px 10px; font-size: 12px; color: var(--gray-600);
  outline: none; cursor: pointer; font-family: 'Lato', sans-serif;
}

/* ── LINE CHART ── */
.line-chart-outer {
  position: relative; width: 100%;
}
.line-chart-svg-wrap {
  width: 100%; overflow: visible;
}
.y-axis-labels {
  display: flex; flex-direction: column; justify-content: space-between;
  position: absolute; left: 0; top: 0; bottom: 22px;
  font-size: 9px; color: var(--gray-400); text-align: right;
  width: 28px; pointer-events: none;
}
.chart-area {
  margin-left: 32px;
}
.x-axis-labels {
  display: flex; justify-content: space-between;
  margin-left: 32px; margin-top: 4px;
}
.x-axis-labels span {
  font-size: 9px; color: var(--gray-400); text-align: center; flex: 1;
}

/* Donut */
.donut-wrap { display: flex; align-items: center; gap: 18px; }
.donut-pos { position: relative; width: 140px; height: 140px; flex-shrink: 0; }
.donut-pos svg { width: 140px; height: 140px; }
.donut-center {
  position: absolute; inset: 0;
  display: flex; flex-direction: column; align-items: center; justify-content: center;
}
.donut-num  { font-size: 22px; font-weight: 900; color: var(--gray-900); line-height: 1; }
.donut-sub  { font-size: 10px; color: var(--gray-400); margin-top: 2px; }
.legend-list { flex: 1; }
.legend-row {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 9px; font-size: 11px;
}
.legend-row:last-child { margin-bottom: 0; }
.legend-left { display: flex; align-items: center; gap: 7px; }
.legend-dot  { width: 11px; height: 11px; border-radius: 3px; flex-shrink: 0; }
.legend-lbl  { color: var(--gray-600); }
.legend-val  { font-weight: 700; color: var(--gray-700); white-space: nowrap; }

/* Bottom two-col */
.dash-bottom { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
.section-hdr {
  font-size: 14px; font-weight: 700; color: var(--gray-700);
  margin-bottom: 14px; display: flex; align-items: center; gap: 7px;
}

/* Mini table */
.mini-table { width: 100%; border-collapse: collapse; }
.mini-table thead th {
  font-size: 11px; font-weight: 700; color: var(--gray-500);
  padding: 0 10px 10px; text-align: left; border-bottom: 2px solid var(--gray-100);
  background: transparent;
}
.mini-table tbody tr { border-bottom: 1px solid var(--gray-100); transition: background .15s; }
.mini-table tbody tr:last-child { border-bottom: none; }
.mini-table tbody tr:hover { background: #f0fdf4; }
.mini-table tbody td { padding: 9px 10px; font-size: 12px; color: var(--gray-700); }
.badge { display: inline-block; padding: 2px 9px; border-radius: 20px; font-size: 11px; font-weight: 700; }
.badge-active   { background: #d1fae5; color: #065f46; }
.badge-inactive { background: #fee2e2; color: #991b1b; }

/* Activity feed */
.activity-feed { display: flex; flex-direction: column; }
.activity-row {
  display: flex; align-items: flex-start; gap: 10px;
  padding: 11px 0; border-bottom: 1px solid var(--gray-100);
}
.activity-row:last-child { border-bottom: none; }
.act-icon {
  width: 34px; height: 34px; border-radius: 9px;
  display: flex; align-items: center; justify-content: center;
  font-size: 15px; flex-shrink: 0;
}
.act-body { flex: 1; }
.act-title { font-size: 12px; font-weight: 700; color: var(--gray-700); line-height: 1.3; }
.act-sub   { font-size: 11px; color: var(--gray-400); margin-top: 2px; }
.act-time  { font-size: 11px; color: var(--gray-400); flex-shrink: 0; padding-top: 1px; }
</style>

<!-- Welcome -->
<div class="welcome-label">Dashboard</div>
<div class="welcome-heading">WELCOME, <span><?= htmlspecialchars(currentUser()['full_name']) ?></span></div>

<!-- ── STAT CARDS ── -->
<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon icon-green">👥</div>
    <div>
      <div class="stat-num"><?= number_format($stats['students']) ?></div>
      <div class="stat-label">Total Students</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon icon-blue">📚</div>
    <div>
      <div class="stat-num"><?= number_format($stats['subjects']) ?></div>
      <div class="stat-label">Total Subjects</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon icon-purple">🏫</div>
    <div>
      <div class="stat-num"><?= number_format($stats['classes']) ?></div>
      <div class="stat-label">Total Classes</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon icon-orange">🏢</div>
    <div>
      <div class="stat-num"><?= number_format($stats['departments']) ?></div>
      <div class="stat-label">Departments</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon icon-teal">🎓</div>
    <div>
      <div class="stat-num"><?= number_format($stats['faculty']) ?></div>
      <div class="stat-label">Faculty Members</div>
    </div>
  </div>
</div>

<!-- ── CHARTS ROW ── -->
<div class="dash-charts">

  <!-- ── Enrollment Overview: SVG Line Chart ── -->
  <div class="chart-card">
    <div class="chart-card-header">
      <div class="chart-card-title">
        <span class="title-icon">📈</span> Enrollment Overview
      </div>
      <select class="chart-year-sel">
        <option>2023-2024</option>
        <option>2022-2023</option>
        <option>2021-2022</option>
      </select>
    </div>

    <?php
    $months  = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    $enroll  = [400, 520, 610, 580, 750, 820, 900, 1100, 1200, 980, 860, 780];
    $maxVal  = 1400;  // y-axis ceiling (matches screenshot ~1,400)
    $minVal  = 0;
    $ySteps  = [0, 200, 400, 600, 800, 1000, 1200, 1400]; // grid lines

    // SVG viewport dimensions
    $svgW = 400;
    $svgH = 140;
    $padL = 0; $padR = 8; $padT = 8; $padB = 0;
    $plotW = $svgW - $padL - $padR;
    $plotH = $svgH - $padT - $padB;

    $n = count($enroll);
    // Compute (x,y) for each data point
    $pts = [];
    foreach ($enroll as $idx => $val) {
        $x = $padL + ($idx / ($n - 1)) * $plotW;
        $y = $padT + $plotH - (($val - $minVal) / ($maxVal - $minVal)) * $plotH;
        $pts[] = [$x, round($y, 2)];
    }

    // Build polyline points string
    $lineStr = implode(' ', array_map(fn($p) => $p[0].','.$p[1], $pts));

    // Build filled area polygon (close to bottom)
    $areaStr  = $lineStr;
    $areaStr .= ' ' . $pts[$n-1][0] . ',' . ($padT + $plotH);  // bottom-right
    $areaStr .= ' ' . $pts[0][0]    . ',' . ($padT + $plotH);  // bottom-left
    ?>

    <!-- Y-axis + chart side by side -->
    <div class="line-chart-outer">

      <!-- Y-axis labels -->
      <div class="y-axis-labels">
        <?php foreach (array_reverse($ySteps) as $step): ?>
          <span><?= $step >= 1000 ? ($step/1000).'k' : $step ?></span>
        <?php endforeach; ?>
      </div>

      <!-- SVG plot area -->
      <div class="chart-area">
        <svg viewBox="0 0 <?= $svgW ?> <?= $svgH ?>"
             preserveAspectRatio="none"
             style="width:100%;height:150px;display:block;"
             xmlns="http://www.w3.org/2000/svg">

          <defs>
            <!-- Gradient fill under line -->
            <linearGradient id="enrollGrad" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%"   stop-color="#52b788" stop-opacity="0.35"/>
              <stop offset="100%" stop-color="#52b788" stop-opacity="0.02"/>
            </linearGradient>
          </defs>

          <!-- Horizontal grid lines -->
          <?php foreach ($ySteps as $step):
            $gy = $padT + $plotH - (($step - $minVal) / ($maxVal - $minVal)) * $plotH;
          ?>
          <line x1="<?= $padL ?>" y1="<?= round($gy,2) ?>"
                x2="<?= $svgW - $padR ?>" y2="<?= round($gy,2) ?>"
                stroke="#e2e8f0" stroke-width="0.6"/>
          <?php endforeach; ?>

          <!-- Filled area under line -->
          <polygon points="<?= $areaStr ?>" fill="url(#enrollGrad)"/>

          <!-- The line itself -->
          <polyline points="<?= $lineStr ?>"
                    fill="none"
                    stroke="#2d6a4f"
                    stroke-width="2"
                    stroke-linejoin="round"
                    stroke-linecap="round"/>

          <!-- Data point dots -->
          <?php foreach ($pts as $i => $p): ?>
          <circle cx="<?= $p[0] ?>" cy="<?= $p[1] ?>"
                  r="3.5" fill="white"
                  stroke="#2d6a4f" stroke-width="2">
            <title><?= $months[$i] ?>: <?= number_format($enroll[$i]) ?> students</title>
          </circle>
          <?php endforeach; ?>

        </svg>

        <!-- X-axis month labels -->
        <div class="x-axis-labels">
          <?php foreach ($months as $m): ?>
            <span><?= $m ?></span>
          <?php endforeach; ?>
        </div>
      </div><!-- /chart-area -->

    </div><!-- /line-chart-outer -->
  </div><!-- /chart-card enrollment -->

  <!-- ── Grade Summary Donut ── -->
  <div class="chart-card">
    <div class="chart-card-header">
      <div class="chart-card-title">
        <span class="title-icon">📊</span> Grade Summary
      </div>
    </div>
    <div class="donut-wrap">
      <div class="donut-pos">
        <svg viewBox="0 0 42 42" xmlns="http://www.w3.org/2000/svg">
          <circle cx="21" cy="21" r="15.915" fill="none" stroke="#e2e8f0" stroke-width="5"/>
          <?php
          $r = 15.915; $circ = 2 * M_PI * $r;
          $offset = 25;
          foreach ($gradeDist as $seg):
            $dash = round($seg['pct'] / 100 * $circ, 3);
            $gap  = round($circ - $dash, 3);
          ?>
          <circle cx="21" cy="21" r="<?= $r ?>" fill="none"
            stroke="<?= $seg['color'] ?>" stroke-width="5"
            stroke-dasharray="<?= $dash ?> <?= $gap ?>"
            stroke-dashoffset="<?= $offset ?>"
            transform="rotate(-90 21 21)"/>
          <?php $offset -= $dash; endforeach; ?>
        </svg>
        <div class="donut-center">
          <div class="donut-num"><?= number_format(array_sum(array_column($gradeDist,'count'))) ?></div>
          <div class="donut-sub">Students</div>
        </div>
      </div>
      <div class="legend-list">
        <?php foreach ($gradeDist as $seg): ?>
        <div class="legend-row">
          <div class="legend-left">
            <div class="legend-dot" style="background:<?= $seg['color'] ?>"></div>
            <div class="legend-lbl"><?= htmlspecialchars($seg['label']) ?></div>
          </div>
          <div class="legend-val"><?= $seg['count'] ?> (<?= $seg['pct'] ?>%)</div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</div><!-- /dash-charts -->

<!-- ── BOTTOM ROW ── -->
<div class="dash-bottom">

  <!-- Recent Students -->
  <div class="card">
    <div class="section-hdr">👥 Recent Students</div>
    <div class="table-wrap">
      <table class="mini-table">
        <thead>
          <tr>
            <th>ID Number</th><th>Name</th><th>Course</th><th>Year Level</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentStudents)): ?>
            <tr><td colspan="5" style="text-align:center;color:var(--gray-400);padding:20px 0;">No students yet.</td></tr>
          <?php else: ?>
            <?php foreach ($recentStudents as $s): ?>
            <tr>
              <td><?= htmlspecialchars($s['student_id']) ?></td>
              <td><?= htmlspecialchars($s['name']) ?></td>
              <td><?= htmlspecialchars($s['course']) ?></td>
              <td><?= htmlspecialchars($s['year_level']) ?></td>
              <td><span class="badge badge-<?= $s['status'] ?>"><?= ucfirst($s['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Recent Activities -->
  <div class="card">
    <div class="section-hdr">🕐 Recent Activities</div>
    <div class="activity-feed">
      <div class="activity-row">
        <div class="act-icon" style="background:#d1fae5;">➕</div>
        <div class="act-body">
          <div class="act-title">New student registered</div>
          <div class="act-sub">Juan Dela Cruz (20341001)</div>
        </div>
        <div class="act-time">10:24 AM</div>
      </div>
      <div class="activity-row">
        <div class="act-icon" style="background:#dbeafe;">✅</div>
        <div class="act-body">
          <div class="act-title">Grades posted for BSIT 2A</div>
          <div class="act-sub">Data Structures and Algorithms</div>
        </div>
        <div class="act-time">Yesterday</div>
      </div>
      <div class="activity-row">
        <div class="act-icon" style="background:#ede9fe;">📚</div>
        <div class="act-body">
          <div class="act-title">New subject added</div>
          <div class="act-sub">Purposive Communication (GE202)</div>
        </div>
        <div class="act-time">May 18</div>
      </div>
      <div class="activity-row">
        <div class="act-icon" style="background:#ccfbf1;">👤</div>
        <div class="act-body">
          <div class="act-title">Faculty account created</div>
          <div class="act-sub">Prof. John Michael Cruz</div>
        </div>
        <div class="act-time">May 18</div>
      </div>
    </div>
  </div>

</div><!-- /dash-bottom -->

<div style="font-size:11px;color:var(--gray-400);text-align:center;margin-top:28px;padding-bottom:20px;">
  ©EducationalSystemsTechnologicalInstitute. All rights reserved.
</div>

<?php include 'includes/footer.php'; ?>