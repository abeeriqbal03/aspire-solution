<?php
/**
 * Aspire Solution — Admin: View Single Lead Detail
 */
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isAdminLoggedIn()) redirect('/admin/login.php');

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('/admin/index.php');

$pdo  = getPDO();
$stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$id]);
$lead = $stmt->fetch();

if (!$lead) {
    redirect('/admin/index.php');
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $newStatus = in_array($_POST['status'], ['new','contacted','closed']) ? $_POST['status'] : 'new';
    $up = $pdo->prepare("UPDATE leads SET status = ? WHERE id = ?");
    $up->execute([$newStatus, $id]);
    $lead['status'] = $newStatus;
    $successMsg = 'Status updated successfully!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lead #<?= $lead['id'] ?> — <?= htmlspecialchars($lead['name']) ?> | Aspire Admin</title>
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
      <a href="/admin/index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="/admin/index.php" class="active"><i class="bi bi-envelope-fill"></i> All Leads</a>
      <h6 style="margin-top:24px;">Website</h6>
      <a href="/index.php" target="_blank"><i class="bi bi-globe"></i> View Website</a>
    </nav>
    <div class="sidebar-footer">
      Logged in as <strong style="color:#fff;"><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="admin-main">
    <div class="admin-topbar">
      <div class="topbar-title">
        <i class="bi bi-person-lines-fill" style="color:var(--primary);margin-right:8px;"></i>
        Lead Detail — #<?= $lead['id'] ?>
      </div>
      <div class="topbar-right">
        <a href="/admin/index.php" class="action-btn action-btn-view">
          <i class="bi bi-arrow-left"></i> Back to Leads
        </a>
        <a href="/admin/logout.php" class="logout-btn"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </div>

    <div class="admin-content">
      <?php if (isset($successMsg)): ?>
        <div class="alert" style="background:#d1fae5;color:#065f46;border:1px solid #6ee7b7;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-weight:500;">
          ✅ <?= htmlspecialchars($successMsg) ?>
        </div>
      <?php endif; ?>

      <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:24px;align-items:start;">

        <!-- Lead Info Card -->
        <div class="section-card">
          <div class="section-card-header">
            <h3><i class="bi bi-person-fill" style="margin-right:8px;color:var(--primary);"></i>Lead Information</h3>
            <span class="status-badge status-<?= $lead['status'] ?>">
              <?= ucfirst($lead['status']) ?>
            </span>
          </div>
          <div style="padding:28px;">
            <?php
            $fields = [
              ['label'=>'Full Name',   'icon'=>'bi-person-fill',      'value'=>$lead['name'],       'link'=>false],
              ['label'=>'Email',       'icon'=>'bi-envelope-fill',    'value'=>$lead['email'],      'link'=>'mailto:'.$lead['email']],
              ['label'=>'Phone',       'icon'=>'bi-telephone-fill',   'value'=>$lead['phone'],      'link'=>'tel:'.$lead['phone']],
              ['label'=>'Service',     'icon'=>'bi-briefcase-fill',   'value'=>$lead['service'],    'link'=>false],
              ['label'=>'IP Address',  'icon'=>'bi-globe',            'value'=>$lead['ip_address'], 'link'=>false],
              ['label'=>'Submitted',   'icon'=>'bi-calendar3',        'value'=>date('d M Y, h:i A', strtotime($lead['created_at'])), 'link'=>false],
            ];
            foreach ($fields as $f): ?>
              <div style="display:flex;gap:16px;align-items:flex-start;padding:16px 0;border-bottom:1px solid var(--gray-200);">
                <div style="width:38px;height:38px;min-width:38px;border-radius:8px;background:var(--blue-soft);color:var(--primary);display:flex;align-items:center;justify-content:center;">
                  <i class="bi <?= $f['icon'] ?>"></i>
                </div>
                <div>
                  <div style="font-size:.78rem;color:var(--gray-500);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;"><?= $f['label'] ?></div>
                  <?php if ($f['link']): ?>
                    <a href="<?= htmlspecialchars($f['link']) ?>" style="font-weight:600;color:var(--primary);font-size:.95rem;">
                      <?= htmlspecialchars($f['value']) ?>
                    </a>
                  <?php else: ?>
                    <div style="font-weight:600;font-size:.95rem;color:var(--navy);"><?= htmlspecialchars($f['value']) ?></div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>

            <!-- Message -->
            <div style="margin-top:24px;">
              <div style="font-size:.78rem;color:var(--gray-500);font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;">
                <i class="bi bi-chat-text-fill" style="color:var(--primary);"></i> Project Message
              </div>
              <div style="background:var(--gray-100);border-radius:10px;padding:20px;line-height:1.75;font-size:.92rem;color:var(--navy);white-space:pre-wrap;">
                <?= htmlspecialchars($lead['message']) ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Actions Card -->
        <div style="display:flex;flex-direction:column;gap:20px;">
          <!-- Status Update -->
          <div class="section-card">
            <div class="section-card-header">
              <h3><i class="bi bi-gear-fill" style="margin-right:8px;color:var(--primary);"></i>Update Status</h3>
            </div>
            <div style="padding:24px;">
              <form method="POST">
                <input type="hidden" name="update_status" value="1" />
                <div style="margin-bottom:16px;">
                  <select name="status" class="filter-select" style="width:100%;padding:11px 14px;font-size:.92rem;">
                    <option value="new"       <?= $lead['status']==='new'?'selected':'' ?>>🟢 New Lead</option>
                    <option value="contacted"  <?= $lead['status']==='contacted'?'selected':'' ?>>🟡 Contacted</option>
                    <option value="closed"     <?= $lead['status']==='closed'?'selected':'' ?>>✅ Closed</option>
                  </select>
                </div>
                <button type="submit" class="action-btn action-btn-view" style="width:100%;padding:10px;font-size:.9rem;">
                  <i class="bi bi-check-circle"></i> Save Status
                </button>
              </form>
            </div>
          </div>

          <!-- Quick Actions -->
          <div class="section-card">
            <div class="section-card-header">
              <h3><i class="bi bi-lightning-fill" style="margin-right:8px;color:var(--primary);"></i>Quick Actions</h3>
            </div>
            <div style="padding:24px;display:flex;flex-direction:column;gap:10px;">
              <a href="mailto:<?= htmlspecialchars($lead['email']) ?>" class="action-btn action-btn-view" style="padding:10px 16px;text-align:center;">
                <i class="bi bi-envelope-fill"></i> Email Client
              </a>
              <a href="https://wa.me/<?= preg_replace('/\D/','',$lead['phone']) ?>?text=Hi+<?= rawurlencode($lead['name']) ?>%2C+this+is+Aspire+Solution+reaching+out+regarding+your+inquiry."
                 target="_blank" class="action-btn" style="padding:10px 16px;text-align:center;background:rgba(37,211,102,.1);color:#059669;">
                <i class="bi bi-whatsapp"></i> WhatsApp Client
              </a>
              <a href="tel:<?= htmlspecialchars($lead['phone']) ?>" class="action-btn" style="padding:10px 16px;text-align:center;background:rgba(96,165,250,.1);color:var(--primary);">
                <i class="bi bi-telephone-fill"></i> Call Client
              </a>
              <a href="/admin/index.php?delete=<?= $lead['id'] ?>"
                 class="action-btn action-btn-del" style="padding:10px 16px;text-align:center;"
                 onclick="return confirm('Permanently delete this lead?')">
                <i class="bi bi-trash-fill"></i> Delete Lead
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>
</body>
</html>
