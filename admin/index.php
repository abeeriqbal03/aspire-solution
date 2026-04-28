<?php
/**
 * Aspire Solution — Admin Dashboard (Leads Manager)
 */
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isAdminLoggedIn()) redirect('/admin/login.php');

$pdo = getPDO();

// Filters
$statusFilter  = $_GET['status']  ?? 'all';
$serviceFilter = $_GET['service'] ?? 'all';
$search        = trim($_GET['search'] ?? '');

// Pagination
$perPage = 10;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

// Build WHERE clause
$where    = [];
$params   = [];
if ($statusFilter !== 'all') {
    $where[] = 'status = :status';
    $params[':status'] = $statusFilter;
}
if ($serviceFilter !== 'all') {
    $where[] = 'service = :service';
    $params[':service'] = $serviceFilter;
}
if ($search !== '') {
    $where[] = '(name LIKE :s OR email LIKE :s2 OR phone LIKE :s3)';
    $params[':s']  = "%$search%";
    $params[':s2'] = "%$search%";
    $params[':s3'] = "%$search%";
}
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM leads $whereSQL");
$countStmt->execute($params);
$totalLeads = (int)$countStmt->fetchColumn();
$totalPages = max(1, ceil($totalLeads / $perPage));

// Fetch
$stmt = $pdo->prepare("SELECT * FROM leads $whereSQL ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$leads = $stmt->fetchAll();

// Stats
$stats = $pdo->query("
  SELECT
    COUNT(*) AS total,
    SUM(status='new') AS new_leads,
    SUM(status='contacted') AS contacted,
    SUM(status='closed') AS closed
  FROM leads
")->fetch();

// Distinct services for dropdown
$services = $pdo->query("SELECT DISTINCT service FROM leads ORDER BY service")->fetchAll(PDO::FETCH_COLUMN);

// Handle status update (AJAX or form)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    header('Content-Type: application/json');
    $lid    = (int)($_POST['lead_id'] ?? 0);
    $newSt  = in_array($_POST['new_status'], ['new','contacted','closed']) ? $_POST['new_status'] : 'new';
    $up     = $pdo->prepare("UPDATE leads SET status = :s WHERE id = :id");
    $up->execute([':s' => $newSt, ':id' => $lid]);
    echo json_encode(['success' => true]);
    exit;
}

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del = $pdo->prepare("DELETE FROM leads WHERE id = ?");
    $del->execute([(int)$_GET['delete']]);
    header('Location: /admin/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard | Aspire Solution</title>
  <meta name="robots" content="noindex, nofollow" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="/css/admin.css" />
</head>
<body>
<div class="admin-wrapper">

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon">AS</div>
      <div class="logo-text">Aspire <span>Admin</span></div>
    </div>
    <nav class="sidebar-nav">
      <h6>Main</h6>
      <a href="/admin/index.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="/admin/index.php"><i class="bi bi-envelope-fill"></i> All Leads</a>
      <a href="/admin/index.php?status=new"><i class="bi bi-star-fill"></i> New Leads
        <?php if ($stats['new_leads'] > 0): ?>
          <span style="margin-left:auto;background:var(--primary);color:#fff;font-size:.7rem;padding:2px 8px;border-radius:50px;"><?= $stats['new_leads'] ?></span>
        <?php endif; ?>
      </a>
      <a href="/admin/index.php?status=contacted"><i class="bi bi-chat-dots-fill"></i> Contacted</a>
      <a href="/admin/index.php?status=closed"><i class="bi bi-check-circle-fill"></i> Closed</a>
      <h6 style="margin-top:24px;">Website</h6>
      <a href="/index.php" target="_blank"><i class="bi bi-globe"></i> View Website</a>
      <a href="/contact.php" target="_blank"><i class="bi bi-send"></i> Contact Page</a>
    </nav>
    <div class="sidebar-footer">
      Logged in as <strong style="color:#fff;"><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="admin-main">
    <!-- Topbar -->
    <div class="admin-topbar">
      <div class="topbar-title">
        <i class="bi bi-speedometer2" style="color:var(--primary);margin-right:8px;"></i>
        Leads Dashboard
      </div>
      <div class="topbar-right">
        <div class="admin-badge">
          <div class="av"><?= strtoupper(substr($_SESSION['admin_username'], 0, 2)) ?></div>
          <?= htmlspecialchars($_SESSION['admin_username']) ?>
        </div>
        <a href="/admin/logout.php" class="logout-btn"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </div>

    <div class="admin-content">
      <!-- Stats Cards -->
      <div class="stats-cards">
        <div class="stat-card">
          <div class="stat-card-icon blue"><i class="bi bi-envelope-fill"></i></div>
          <div class="stat-card-info">
            <div class="num"><?= $stats['total'] ?></div>
            <div class="lbl">Total Leads</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-card-icon green"><i class="bi bi-star-fill"></i></div>
          <div class="stat-card-info">
            <div class="num"><?= $stats['new_leads'] ?></div>
            <div class="lbl">New Leads</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-card-icon orange"><i class="bi bi-chat-dots-fill"></i></div>
          <div class="stat-card-info">
            <div class="num"><?= $stats['contacted'] ?></div>
            <div class="lbl">Contacted</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-card-icon cyan"><i class="bi bi-check-circle-fill"></i></div>
          <div class="stat-card-info">
            <div class="num"><?= $stats['closed'] ?></div>
            <div class="lbl">Closed Deals</div>
          </div>
        </div>
      </div>

      <!-- Leads Table -->
      <div class="section-card">
        <div class="section-card-header">
          <h3><i class="bi bi-table" style="margin-right:8px;color:var(--primary);"></i>Lead Submissions</h3>
          <span class="card-badge"><?= $totalLeads ?> Total</span>
        </div>

        <!-- Filters Bar -->
        <div class="filters-bar">
          <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;width:100%;">
            <input type="text" name="search" class="search-input"
                   placeholder="&#128269; Search by name, email or phone…"
                   value="<?= htmlspecialchars($search) ?>" />
            <select name="status" class="filter-select">
              <option value="all" <?= $statusFilter==='all'?'selected':'' ?>>All Status</option>
              <option value="new"       <?= $statusFilter==='new'?'selected':'' ?>>New</option>
              <option value="contacted" <?= $statusFilter==='contacted'?'selected':'' ?>>Contacted</option>
              <option value="closed"    <?= $statusFilter==='closed'?'selected':'' ?>>Closed</option>
            </select>
            <select name="service" class="filter-select">
              <option value="all">All Services</option>
              <?php foreach ($services as $svc): ?>
                <option value="<?= htmlspecialchars($svc) ?>" <?= $serviceFilter===$svc?'selected':'' ?>>
                  <?= htmlspecialchars($svc) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="action-btn action-btn-view" style="padding:8px 18px;">
              <i class="bi bi-funnel"></i> Filter
            </button>
            <a href="/admin/index.php" class="action-btn" style="padding:8px 18px;background:var(--gray-100);color:var(--gray-500);">
              Clear
            </a>
          </form>
        </div>

        <!-- Table -->
        <div style="overflow-x:auto;">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Service</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($leads)): ?>
                <tr><td colspan="8" style="text-align:center;color:var(--gray-500);padding:40px;">No leads found.</td></tr>
              <?php else: ?>
                <?php foreach ($leads as $i => $lead): ?>
                  <tr id="row-<?= $lead['id'] ?>">
                    <td style="font-weight:700;color:var(--gray-500);"><?= $offset + $i + 1 ?></td>
                    <td style="font-weight:600;"><?= htmlspecialchars($lead['name']) ?></td>
                    <td><a href="mailto:<?= htmlspecialchars($lead['email']) ?>" style="color:var(--primary);"><?= htmlspecialchars($lead['email']) ?></a></td>
                    <td><a href="https://wa.me/<?= preg_replace('/\D/','',$lead['phone']) ?>" target="_blank" style="color:var(--primary);"><?= htmlspecialchars($lead['phone']) ?></a></td>
                    <td>
                      <span style="background:var(--blue-soft);color:var(--primary);padding:3px 10px;border-radius:50px;font-size:.78rem;font-weight:600;">
                        <?= htmlspecialchars($lead['service']) ?>
                      </span>
                    </td>
                    <td>
                      <select class="status-select filter-select" data-id="<?= $lead['id'] ?>"
                              style="font-size:.78rem;padding:4px 10px;border-radius:6px;font-weight:700;">
                        <option value="new"       <?= $lead['status']==='new'?'selected':'' ?>>🟢 New</option>
                        <option value="contacted"  <?= $lead['status']==='contacted'?'selected':'' ?>>🟡 Contacted</option>
                        <option value="closed"     <?= $lead['status']==='closed'?'selected':'' ?>>✅ Closed</option>
                      </select>
                    </td>
                    <td style="color:var(--gray-500);font-size:.82rem;">
                      <?= date('d M Y', strtotime($lead['created_at'])) ?>
                    </td>
                    <td>
                      <div style="display:flex;gap:6px;">
                        <a href="/admin/view-lead.php?id=<?= $lead['id'] ?>" class="action-btn action-btn-view" title="View Details">
                          <i class="bi bi-eye"></i>
                        </a>
                        <a href="mailto:<?= htmlspecialchars($lead['email']) ?>" class="action-btn action-btn-view" title="Email" style="background:rgba(34,197,94,.1);color:#059669;">
                          <i class="bi bi-envelope"></i>
                        </a>
                        <a href="/admin/index.php?delete=<?= $lead['id'] ?>"
                           class="action-btn action-btn-del" title="Delete"
                           onclick="return confirm('Delete this lead from <?= htmlspecialchars($lead['name']) ?>?')">
                          <i class="bi bi-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
          <div class="pagination">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
              <?php
              $params2 = $_GET;
              $params2['page'] = $p;
              $qStr = http_build_query($params2);
              ?>
              <a href="/admin/index.php?<?= $qStr ?>" class="page-btn <?= $p===$page?'active':'' ?>"><?= $p ?></a>
            <?php endfor; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>

<script>
// Status update via AJAX (no page reload)
document.querySelectorAll('.status-select').forEach(sel => {
  sel.addEventListener('change', async function() {
    const id = this.dataset.id;
    const status = this.value;
    const formData = new FormData();
    formData.append('update_status','1');
    formData.append('lead_id', id);
    formData.append('new_status', status);
    const resp = await fetch('/admin/index.php', { method:'POST', body: formData });
    const data = await resp.json();
    if (!data.success) alert('Failed to update status. Please try again.');
  });
});
</script>
</body>
</html>
