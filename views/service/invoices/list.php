<?php $org = Tenant::current(); $base = '/' . $org['slug']; require __DIR__ . '/../../layouts/header.php'; require_once __DIR__ . '/../../shared/row-menu.php';
$badge = ['PAID'=>'bg-green-100 text-green-700','PARTIAL'=>'bg-amber-100 text-amber-700','UNPAID'=>'bg-slate-100 text-slate-600','CANCELLED'=>'bg-red-100 text-red-700'];
?>

<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
  <h1 class="text-xl font-semibold text-slate-900 whitespace-nowrap">Service Invoices</h1>
  <div class="flex items-center gap-2">
    <?php if ($isAdmin): $exportUrl = $base . '/service-invoices/export'; require __DIR__ . '/../../shared/export-menu.php'; endif; ?>
    <a href="<?= $base ?>/service-invoices/new" class="whitespace-nowrap bg-indigo-600 text-white text-sm font-medium px-4 py-2.5 md:py-2 rounded hover:bg-indigo-700">+ New Invoice</a>
  </div>
</div>

<!-- Phone: one card per invoice. The whole top part opens the invoice; Remind is one tap; Edit/Delete sit behind the ⋯ menu. -->
<div class="md:hidden space-y-2.5">
  <?php foreach ($invoices as $i): $bal = (float)$i['balance_amount']; $open = $i['status'] !== 'CANCELLED'; ?>
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
    <a href="<?= $base ?>/service-invoices/view/<?= (int)$i['id'] ?>" class="block p-4 pb-3">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="font-semibold text-slate-900 truncate"><?= h($i['customer_name'] ?? 'Walk-in') ?></div>
          <div class="mt-0.5 text-xs text-slate-500"><?= h($i['invoice_no']) ?> · <?= formatDate($i['invoice_date']) ?></div>
        </div>
        <div class="shrink-0 text-right">
          <div class="text-base font-bold text-slate-900"><?= formatCurrency((float)$i['grand_total']) ?></div>
          <span class="mt-1 inline-block text-[11px] font-medium px-2 py-0.5 rounded-full <?= $badge[$i['status']] ?? '' ?>"><?= h($i['status']) ?></span>
        </div>
      </div>
      <?php if ($bal > 0 && $open): ?><div class="mt-2 text-xs font-semibold text-amber-700">Balance due <?= formatCurrency($bal) ?></div><?php endif; ?>
    </a>
    <div class="flex items-center justify-between gap-2 border-t border-slate-100 px-3 py-1.5">
      <?php if ($bal > 0 && $open && !empty($i['mobile'])): ?>
        <?php $msg = serviceBalanceReminderMessage($org['name'], $i['customer_name'] ?: 'Customer', $i['invoice_no'], $bal, $org['phone'] ?? null); ?>
        <a href="<?= h(whatsappLink($i['mobile'], $msg)) ?>" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-1.5 rounded-full bg-green-50 px-4 text-sm font-semibold text-green-700 active:bg-green-100">💬 Remind</a>
      <?php else: ?>
        <a href="<?= $base ?>/service-invoices/view/<?= (int)$i['id'] ?>" class="inline-flex min-h-11 items-center rounded-full px-4 text-sm font-semibold text-indigo-600 active:bg-indigo-50">Open →</a>
      <?php endif; ?>
      <?php if ($open || $isAdmin): ?>
        <?= rowMenuStart() ?>
          <?php if ($open) echo rowMenuLink($base . '/service-invoices/edit/' . (int)$i['id'], 'Edit'); ?>
          <?php if ($isAdmin) echo rowMenuDelete($base . '/service-invoices/delete/' . (int)$i['id'], "Delete invoice {$i['invoice_no']} permanently?\n\nStock is put back. This cannot be undone."); ?>
        <?= rowMenuEnd() ?>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (empty($invoices)): ?><div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-slate-400">No invoices yet.</div><?php endif; ?>
  <?php if ($totalPages > 1): ?><div class="bg-white rounded-2xl border border-slate-200"><?= renderPagination($page, $totalPages, $base . '/service-invoices') ?></div><?php endif; ?>
</div>

<!-- Desktop / tablet: the table -->
<div class="hidden md:block bg-white rounded-lg shadow-sm border border-slate-200 overflow-x-auto">
  <table class="w-full text-sm sticky-actions">
    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
      <tr><th class="text-left px-4 py-2">Invoice #</th><th class="text-left px-4 py-2">Date</th><th class="text-left px-4 py-2">Customer</th><th class="text-right px-4 py-2">Amount</th><th class="text-center px-4 py-2">Status</th><th class="px-4 py-2"></th></tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
      <?php foreach ($invoices as $i): $bal = (float)$i['balance_amount']; ?>
      <tr class="hover:bg-slate-50 cursor-pointer" onclick="location.href='<?= $base ?>/service-invoices/view/<?= (int)$i['id'] ?>'">
        <td class="px-4 py-2 font-medium text-slate-900"><?= h($i['invoice_no']) ?></td>
        <td class="px-4 py-2 text-slate-500"><?= formatDate($i['invoice_date']) ?></td>
        <td class="px-4 py-2 text-slate-600"><?= h($i['customer_name'] ?? 'Walk-in') ?></td>
        <td class="px-4 py-2 text-right font-medium"><?= formatCurrency((float)$i['grand_total']) ?></td>
        <td class="px-4 py-2 text-center">
          <span class="text-xs px-2 py-0.5 rounded-full <?= $badge[$i['status']] ?? '' ?>"><?= h($i['status']) ?></span>
        </td>
        <td class="px-4 py-2 text-right" onclick="event.stopPropagation()">
          <?php if ($bal > 0 && !empty($i['mobile'])): ?>
            <?php $msg = serviceBalanceReminderMessage($org['name'], $i['customer_name'] ?: 'Customer', $i['invoice_no'], $bal, $org['phone'] ?? null); ?>
            <a href="<?= h(whatsappLink($i['mobile'], $msg)) ?>" target="_blank" rel="noopener" class="text-green-600 hover:underline text-xs">💬 Remind</a>
          <?php endif; ?>
          <a href="<?= $base ?>/service-invoices/view/<?= (int)$i['id'] ?>" class="text-indigo-600 hover:underline text-xs ml-2">View</a>
          <?php if ($i['status'] !== 'CANCELLED'): ?>
            <a href="<?= $base ?>/service-invoices/edit/<?= (int)$i['id'] ?>" class="text-slate-600 hover:underline text-xs ml-2">Edit</a>
          <?php endif; ?>
          <?php if ($isAdmin): ?>
          <form method="POST" action="<?= $base ?>/service-invoices/delete/<?= (int)$i['id'] ?>" class="inline" onsubmit="return confirm('Delete invoice <?= h($i['invoice_no']) ?> permanently?\n\nStock is put back. This cannot be undone.');">
            <?= CsrfHelper::getField() ?>
            <button class="text-red-600 hover:underline text-xs ml-2">Delete</button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($invoices)): ?>
      <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No invoices yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  <?= renderPagination($page, $totalPages, $base . '/service-invoices') ?>
</div>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
