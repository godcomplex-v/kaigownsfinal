<?php
declare(strict_types=1);
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/session_guard.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/pagination.php';
session_guard('customer');
$db=get_db(); $uid=(int)$_SESSION['user_id']; $success=''; $error='';
if (is_post()) {
    $action=post('action');
    if ($action==='create') {
        $item_id=(int)post('item_id') ?: null; $date=post('fitting_date'); $time=post('fitting_time'); $notes=post('notes');
        if (!$date || !$time || strtotime($date) < strtotime(date('Y-m-d'))) $error='Please choose a valid future fitting date and time.';
        else {
            $chk=$db->prepare("SELECT COUNT(*) FROM fitting_appointments WHERE fitting_date=:d AND fitting_time=:t AND status IN ('pending','approved')");
            $chk->execute([':d'=>$date,':t'=>$time]);
            if ((int)$chk->fetchColumn()>0) $error='That fitting schedule is already taken. Please choose another time.';
            else {
                $ins=$db->prepare('INSERT INTO fitting_appointments (customer_id,item_id,fitting_date,fitting_time,notes) VALUES (:c,:i,:d,:t,:n)');
                $ins->execute([':c'=>$uid,':i'=>$item_id,':d'=>$date,':t'=>$time,':n'=>$notes?:null]);
                $fitId=(int)$db->lastInsertId();
                $msg='New fitting appointment request from '.($_SESSION['name'] ?? 'Customer').' on '.date('M d, Y',strtotime($date)).' at '.date('h:i A',strtotime($time)).'.';
                $users=$db->query("SELECT id FROM users WHERE role IN ('admin','staff') AND status='active'")->fetchAll();
                $notif=$db->prepare('INSERT INTO notifications (user_id,message,type) VALUES (:u,:m,:ty)');
                foreach($users as $u) $notif->execute([':u'=>$u['id'],':m'=>$msg,':ty'=>'fitting_request']);
                $success='Fitting request submitted successfully.';
            }
        }
    } elseif ($action==='cancel') {
        $id=(int)post('id');
        $up=$db->prepare("UPDATE fitting_appointments SET status='cancelled' WHERE id=:id AND customer_id=:c AND status='pending'");
        $up->execute([':id'=>$id,':c'=>$uid]);
        $success=$up->rowCount() ? 'Fitting request cancelled.' : 'Only pending fitting requests can be cancelled.';
    }
}
$items=$db->query("SELECT id,name,size FROM items WHERE status!='retired' ORDER BY name")->fetchAll();
$status=get_param('status'); $where=['f.customer_id=:uid']; $params=[':uid'=>$uid];
if (in_array($status,['pending','approved','rejected','completed','cancelled'],true)){ $where[]='f.status=:status'; $params[':status']=$status; }
$where_sql=implode(' AND ',$where);
$cnt=$db->prepare("SELECT COUNT(*) FROM fitting_appointments f WHERE $where_sql"); $cnt->execute($params); $total=(int)$cnt->fetchColumn(); $pag=paginate($total,15);
$stmt=$db->prepare("SELECT f.*, i.name item_name, i.size item_size, s.name staff_name FROM fitting_appointments f LEFT JOIN items i ON i.id=f.item_id LEFT JOIN users s ON s.id=f.staff_id WHERE $where_sql ORDER BY f.fitting_date DESC, f.fitting_time DESC LIMIT :limit OFFSET :offset");
foreach($params as $k=>$v)$stmt->bindValue($k,$v); $stmt->bindValue(':limit',$pag['per_page'],PDO::PARAM_INT); $stmt->bindValue(':offset',$pag['offset'],PDO::PARAM_INT); $stmt->execute(); $rows=$stmt->fetchAll();
$qs=http_build_query(array_filter(['status'=>$status])); $url_pattern=APP_URL.'/customer/fittings/index.php?'.($qs?$qs.'&':'').'page=%d'; $active_nav='fittings';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Book a Fitting — <?= e(APP_NAME) ?></title><link rel="stylesheet" href="<?= e(APP_URL) ?>/assets/css/base.css"><link rel="stylesheet" href="<?= e(APP_URL) ?>/assets/css/customer.css"><link rel="stylesheet" href="<?= e(APP_URL) ?>/assets/css/tables.css"><link rel="stylesheet" href="<?= e(APP_URL) ?>/assets/css/customer_dash.css"></head><body>
<?php require __DIR__ . '/../partials/sidebar.php'; ?><main class="main-content"><header class="topbar"><h2>Book a Fitting</h2></header><section class="page-body">
<?php if($success): ?><div class="alert alert--success"><?= e($success) ?></div><?php endif; ?><?php if($error): ?><div class="alert alert--error"><?= e($error) ?></div><?php endif; ?>
<div class="request-form-wrap"><h3 class="request-title">New Fitting Appointment</h3><form method="POST"><input type="hidden" name="action" value="create"><div class="form-row"><div class="form-group"><label>Preferred gown <span class="field-hint">optional</span></label><select name="item_id"><option value="">General fitting / not sure yet</option><?php foreach($items as $it): ?><option value="<?= (int)$it['id'] ?>"><?= e($it['name']) ?><?= $it['size']?' — Size '.e($it['size']):'' ?></option><?php endforeach; ?></select></div><div class="form-group"><label>Fitting date <span class="required">*</span></label><input type="date" name="fitting_date" min="<?= date('Y-m-d') ?>" required></div></div><div class="form-row"><div class="form-group"><label>Fitting time <span class="required">*</span></label><input type="time" name="fitting_time" min="09:00" max="18:00" required><small class="field-hint">Store hours: 9:00 AM – 6:00 PM</small></div><div class="form-group"><label>Notes</label><textarea name="notes" rows="2" placeholder="Event date, size concern, preferred style..."></textarea></div></div><button class="btn btn--primary" type="submit">Submit Fitting Request</button></form></div>
<div class="table-toolbar"><form method="GET" class="toolbar-filters"><select name="status" class="toolbar-select"><option value="">All statuses</option><?php foreach(['pending','approved','rejected','completed','cancelled'] as $s): ?><option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select><button class="btn btn--primary">Filter</button></form><span class="table-count"><?= $total ?> fitting<?= $total!==1?'s':'' ?></span></div>
<div class="table-wrap"><table class="data-table"><thead><tr><th>Schedule</th><th>Gown</th><th>Status</th><th>Staff</th><th>Notes</th><th>Action</th></tr></thead><tbody><?php if(!$rows): ?><tr><td colspan="6" class="table-empty">No fitting appointments yet.</td></tr><?php else: foreach($rows as $r): ?><tr><td><?= fmt_date($r['fitting_date']) ?><br><small><?= date('h:i A',strtotime($r['fitting_time'])) ?></small></td><td><?= e($r['item_name'] ?? 'General fitting') ?></td><td><span class="badge badge--<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td><td><?= e($r['staff_name'] ?? '—') ?></td><td><?= e($r['staff_notes'] ?: ($r['notes'] ?: '—')) ?></td><td><?php if($r['status']==='pending'): ?><form method="POST"><input type="hidden" name="action" value="cancel"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn--sm btn--danger">Cancel</button></form><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; endif; ?></tbody></table></div><?= pagination_html($pag,$url_pattern) ?>
</section></main></body></html>
