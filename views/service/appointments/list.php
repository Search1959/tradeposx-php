<?php $org = Tenant::current(); $base = '/' . $org['slug']; require __DIR__ . '/../../layouts/header.php'; require_once __DIR__ . '/../../shared/row-menu.php';
$statusColors = ['Scheduled'=>'bg-slate-100 text-slate-600','In-Progress'=>'bg-blue-100 text-blue-700','Completed'=>'bg-green-100 text-green-700','Cancelled'=>'bg-red-100 text-red-700','No-Show'=>'bg-amber-100 text-amber-700'];
?>

<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
  <h1 class="text-xl font-semibold text-slate-900">Appointments</h1>
  <a href="<?= $base ?>/appointments/new" class="whitespace-nowrap bg-indigo-600 text-white text-sm font-medium px-4 py-2.5 md:py-2 rounded hover:bg-indigo-700">+ New Appointment</a>
</div>

<!-- Phone: one card per booking, with the status one tap away -->
<div class="md:hidden space-y-2.5">
  <?php foreach ($appointments as $a): ?>
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
    <div class="flex items-start justify-between gap-3">
      <div class="min-w-0">
        <div class="font-semibold text-slate-900 truncate"><?= h($a['customer_name'] ?? '') ?: 'Walk-in' ?></div>
        <div class="mt-0.5 text-xs text-slate-500"><?= h($a['service_name'] ?? '') ?><?= !empty($a['staff_name']) ? ' · ' . h($a['staff_name']) : '' ?></div>
      </div>
      <div class="shrink-0 text-right">
        <div class="text-base font-bold text-slate-900"><?= h(substr($a['appt_time'], 0, 5)) ?></div>
        <div class="text-xs text-slate-500"><?= formatDate($a['appt_date']) ?></div>
      </div>
    </div>
    <div class="mt-3 flex items-center gap-2">
      <form method="POST" action="<?= $base ?>/appointments/status/<?= (int)$a['id'] ?>" class="min-w-0 flex-1">
        <?= CsrfHelper::getField() ?>
        <select name="status" onchange="this.form.submit()" aria-label="Status" class="w-full min-h-11 rounded-full border-0 px-4 text-sm font-semibold <?= $statusColors[$a['status']] ?? 'bg-slate-100 text-slate-600' ?>">
          <?php foreach (['Scheduled','In-Progress','Completed','Cancelled','No-Show'] as $st): ?>
            <option value="<?= $st ?>" <?= $a['status']===$st?'selected':'' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
      </form>
      <?php if (!empty($a['mobile'])): ?>
        <a href="tel:<?= h(preg_replace('/[^\d+]/', '', $a['mobile'])) ?>" class="inline-flex min-h-11 shrink-0 items-center gap-1.5 rounded-full bg-sky-50 px-4 text-sm font-semibold text-sky-700 active:bg-sky-100">📞 Call</a>
      <?php endif; ?>
      <?= rowMenuStart() ?>
        <?= rowMenuLink($base . '/appointments/edit/' . (int)$a['id'], 'Edit') ?>
        <?= rowMenuDelete($base . '/appointments/delete/' . (int)$a['id'], 'Delete this appointment?') ?>
      <?= rowMenuEnd() ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (empty($appointments)): ?><div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-slate-400">No appointments yet.</div><?php endif; ?>
  <?php if ($totalPages > 1): ?><div class="bg-white rounded-2xl border border-slate-200"><?= renderPagination($page, $totalPages, $base . '/appointments') ?></div><?php endif; ?>
</div>

<!-- Desktop / tablet: the table -->
<div class="hidden md:block bg-white rounded-lg shadow-sm border border-slate-200 overflow-x-auto">
  <table class="w-full text-sm sticky-actions">
    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
      <tr><th class="text-left px-4 py-2">Date/Time</th><th class="text-left px-4 py-2">Customer</th><th class="text-left px-4 py-2">Service</th><th class="text-left px-4 py-2">Staff</th><th class="text-center px-4 py-2">Status</th><th class="px-4 py-2"></th></tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
      <?php foreach ($appointments as $a): ?>
      <tr>
        <td class="px-4 py-2 text-slate-600"><?= formatDate($a['appt_date']) ?> <?= h(substr($a['appt_time'],0,5)) ?></td>
        <td class="px-4 py-2 font-medium text-slate-900"><?= h($a['customer_name'] ?? '') ?><div class="text-xs text-slate-400"><?= h($a['mobile'] ?? '') ?></div></td>
        <td class="px-4 py-2 text-slate-600"><?= h($a['service_name'] ?? '') ?></td>
        <td class="px-4 py-2 text-slate-600"><?= h($a['staff_name'] ?? '—') ?></td>
        <td class="px-4 py-2 text-center">
          <form method="POST" action="<?= $base ?>/appointments/status/<?= (int)$a['id'] ?>" class="inline">
            <?= CsrfHelper::getField() ?>
            <select name="status" onchange="this.form.submit()" class="text-xs px-2 py-0.5 rounded-full border-0 <?= $statusColors[$a['status']] ?? '' ?>">
              <?php foreach (['Scheduled','In-Progress','Completed','Cancelled','No-Show'] as $st): ?>
                <option value="<?= $st ?>" <?= $a['status']===$st?'selected':'' ?>><?= $st ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        </td>
        <td class="px-4 py-2 text-right whitespace-nowrap">
          <a href="<?= $base ?>/appointments/edit/<?= (int)$a['id'] ?>" class="text-indigo-600 hover:underline text-xs">Edit</a>
          <form method="POST" action="<?= $base ?>/appointments/delete/<?= (int)$a['id'] ?>" class="inline" onsubmit="return confirm('Delete?');">
            <?= CsrfHelper::getField() ?><button class="text-red-600 hover:underline text-xs ml-2">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($appointments)): ?>
      <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No appointments yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  <?= renderPagination($page, $totalPages, $base . '/appointments') ?>
</div>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
