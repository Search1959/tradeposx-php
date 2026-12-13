<?php $org = Tenant::current(); $base = '/' . $org['slug']; require __DIR__ . '/../../layouts/header.php'; require_once __DIR__ . '/../../shared/row-menu.php';
$statusColors = ['Draft'=>'bg-slate-100 text-slate-600','Sent'=>'bg-blue-100 text-blue-700','Approved'=>'bg-green-100 text-green-700','ConvertedToJob'=>'bg-purple-100 text-purple-700','ConvertedToInvoice'=>'bg-emerald-100 text-emerald-700'];
$statusLabel = fn(string $s) => str_replace(['ConvertedToJob','ConvertedToInvoice'], ['Converted (Job)','Converted (Invoice)'], $s);
?>

<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
  <h1 class="text-xl font-semibold text-slate-900 whitespace-nowrap">Service Quotations</h1>
  <a href="<?= $base ?>/service-quotations/new" class="whitespace-nowrap bg-indigo-600 text-white text-sm font-medium px-4 py-2.5 md:py-2 rounded hover:bg-indigo-700">+ New Quotation</a>
</div>

<!-- Phone: one card per quotation -->
<div class="md:hidden space-y-2.5">
  <?php foreach ($quotations as $q): $converted = in_array($q['status'], ['ConvertedToJob', 'ConvertedToInvoice'], true); ?>
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
    <a href="<?= $base ?>/service-quotations/view/<?= (int)$q['id'] ?>" class="block p-4 pb-3">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="font-semibold text-slate-900 truncate"><?= h($q['customer_name'] ?? 'Walk-in') ?></div>
          <div class="mt-0.5 text-xs text-slate-500"><?= h($q['quote_no']) ?> · <?= formatDate($q['quote_date']) ?></div>
        </div>
        <div class="shrink-0 text-right">
          <div class="text-base font-bold text-slate-900"><?= formatCurrency((float)$q['grand_total']) ?></div>
          <span class="mt-1 inline-block text-[11px] font-medium px-2 py-0.5 rounded-full <?= $statusColors[$q['status']] ?? '' ?>"><?= h($statusLabel($q['status'])) ?></span>
        </div>
      </div>
    </a>
    <div class="flex items-center justify-between gap-2 border-t border-slate-100 px-3 py-1.5">
      <a href="<?= $base ?>/service-quotations/view/<?= (int)$q['id'] ?>" class="inline-flex min-h-11 items-center rounded-full px-4 text-sm font-semibold text-indigo-600 active:bg-indigo-50">Open →</a>
      <?php if (!$converted): ?>
        <?= rowMenuStart() ?>
          <?= rowMenuLink($base . '/service-quotations/edit/' . (int)$q['id'], 'Edit') ?>
          <?= rowMenuDelete($base . '/service-quotations/delete/' . (int)$q['id'], 'Delete this quotation?') ?>
        <?= rowMenuEnd() ?>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (empty($quotations)): ?><div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-slate-400">No quotations yet.</div><?php endif; ?>
  <?php if ($totalPages > 1): ?><div class="bg-white rounded-2xl border border-slate-200"><?= renderPagination($page, $totalPages, $base . '/service-quotations') ?></div><?php endif; ?>
</div>

<!-- Desktop / tablet: the table -->
<div class="hidden md:block bg-white rounded-lg shadow-sm border border-slate-200 overflow-x-auto">
  <table class="w-full text-sm sticky-actions">
    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
      <tr><th class="text-left px-4 py-2">Quote #</th><th class="text-left px-4 py-2">Date</th><th class="text-left px-4 py-2">Customer</th><th class="text-right px-4 py-2">Amount</th><th class="text-center px-4 py-2">Status</th><th class="px-4 py-2"></th></tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
      <?php foreach ($quotations as $q): $converted = in_array($q['status'], ['ConvertedToJob', 'ConvertedToInvoice'], true); ?>
      <tr class="hover:bg-slate-50 cursor-pointer" onclick="location.href='<?= $base ?>/service-quotations/view/<?= (int)$q['id'] ?>'">
        <td class="px-4 py-2 font-medium text-slate-900"><?= h($q['quote_no']) ?></td>
        <td class="px-4 py-2 text-slate-500"><?= formatDate($q['quote_date']) ?></td>
        <td class="px-4 py-2 text-slate-600"><?= h($q['customer_name'] ?? 'Walk-in') ?></td>
        <td class="px-4 py-2 text-right font-medium"><?= formatCurrency((float)$q['grand_total']) ?></td>
        <td class="px-4 py-2 text-center"><span class="text-xs px-2 py-0.5 rounded-full <?= $statusColors[$q['status']] ?? '' ?>"><?= h($statusLabel($q['status'])) ?></span></td>
        <td class="px-4 py-2 text-right whitespace-nowrap" onclick="event.stopPropagation()">
          <a href="<?= $base ?>/service-quotations/view/<?= (int)$q['id'] ?>" class="text-indigo-600 hover:underline text-xs mr-2">View</a>
          <?php if (!$converted): ?>
            <a href="<?= $base ?>/service-quotations/edit/<?= (int)$q['id'] ?>" class="text-indigo-600 hover:underline text-xs">Edit</a>
            <form method="POST" action="<?= $base ?>/service-quotations/delete/<?= (int)$q['id'] ?>" class="inline" onsubmit="return confirm('Delete this quotation?');">
              <?= CsrfHelper::getField() ?>
              <button class="text-red-600 hover:underline text-xs ml-2">Delete</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($quotations)): ?>
      <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No quotations yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  <?= renderPagination($page, $totalPages, $base . '/service-quotations') ?>
</div>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
