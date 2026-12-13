<?php $org = Tenant::current(); $base = '/' . $org['slug']; require __DIR__ . '/../../layouts/header.php'; require_once __DIR__ . '/../../shared/row-menu.php'; ?>

<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
  <h1 class="text-xl font-semibold text-slate-900 whitespace-nowrap">Service Customers</h1>
  <form method="GET" class="order-last w-full md:order-none md:w-auto md:flex-1 md:max-w-xs">
    <input type="text" name="q" value="<?= h($_GET['q'] ?? '') ?>" placeholder="Search name / mobile" class="w-full rounded border border-slate-300 px-3 py-2.5 md:py-1.5 text-base md:text-sm">
  </form>
  <a href="<?= $base ?>/service-customers/new" class="bg-indigo-600 text-white text-sm font-medium px-4 py-2.5 md:py-2 rounded hover:bg-indigo-700 whitespace-nowrap">+ New Customer</a>
</div>

<!-- Phone: one card per customer -->
<div class="md:hidden space-y-2.5">
  <?php foreach ($customers as $c): ?>
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
    <a href="<?= $base ?>/service-customers/view/<?= (int)$c['id'] ?>" class="block p-4 pb-3">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="font-semibold text-slate-900 truncate"><?= h($c['name']) ?></div>
          <div class="mt-0.5 text-xs text-slate-500"><?= h($c['mobile']) ?><?= !empty($c['sector']) ? ' · ' . h($c['sector']) : '' ?></div>
        </div>
        <div class="shrink-0 text-right">
          <div class="text-[11px] uppercase tracking-wide text-slate-400">Total spent</div>
          <div class="text-base font-bold text-slate-900"><?= formatCurrency((float)$c['total_spent']) ?></div>
        </div>
      </div>
    </a>
    <div class="flex items-center justify-between gap-2 border-t border-slate-100 px-3 py-1.5">
      <div class="flex items-center gap-2">
        <?php if (!empty($c['mobile'])): ?>
          <a href="tel:<?= h(preg_replace('/[^\d+]/', '', $c['mobile'])) ?>" class="inline-flex min-h-11 items-center gap-1.5 rounded-full bg-sky-50 px-4 text-sm font-semibold text-sky-700 active:bg-sky-100">📞 Call</a>
          <a href="<?= h(whatsappLink($c['mobile'], '')) ?>" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-1.5 rounded-full bg-green-50 px-4 text-sm font-semibold text-green-700 active:bg-green-100">💬 WhatsApp</a>
        <?php else: ?>
          <a href="<?= $base ?>/service-customers/view/<?= (int)$c['id'] ?>" class="inline-flex min-h-11 items-center rounded-full px-4 text-sm font-semibold text-indigo-600 active:bg-indigo-50">Open →</a>
        <?php endif; ?>
      </div>
      <?= rowMenuStart() ?>
        <?= rowMenuLink($base . '/service-customers/edit/' . (int)$c['id'], 'Edit') ?>
        <?= rowMenuDelete($base . '/service-customers/delete/' . (int)$c['id'], 'Delete this customer?') ?>
      <?= rowMenuEnd() ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (empty($customers)): ?><div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-slate-400">No service customers yet.</div><?php endif; ?>
  <?php if ($totalPages > 1): ?><div class="bg-white rounded-2xl border border-slate-200"><?= renderPagination($page, $totalPages, $base . '/service-customers', ['q' => $_GET['q'] ?? '']) ?></div><?php endif; ?>
</div>

<!-- Desktop / tablet: the table -->
<div class="hidden md:block bg-white rounded-lg shadow-sm border border-slate-200 overflow-x-auto">
  <table class="w-full text-sm sticky-actions">
    <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
      <tr><th class="text-left px-4 py-2">Name</th><th class="text-left px-4 py-2">Mobile</th><th class="text-left px-4 py-2">Sector</th><th class="text-right px-4 py-2">Total Spent</th><th class="px-4 py-2"></th></tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
      <?php foreach ($customers as $c): ?>
      <tr>
        <td class="px-4 py-2 font-medium text-slate-900"><?= h($c['name']) ?></td>
        <td class="px-4 py-2 text-slate-600"><?= h($c['mobile']) ?></td>
        <td class="px-4 py-2 text-slate-600"><?= h($c['sector'] ?? '') ?></td>
        <td class="px-4 py-2 text-right"><?= formatCurrency((float)$c['total_spent']) ?></td>
        <td class="px-4 py-2 text-right whitespace-nowrap">
          <a href="<?= $base ?>/service-customers/view/<?= (int)$c['id'] ?>" class="text-indigo-600 hover:underline text-xs">View</a>
          <a href="<?= $base ?>/service-customers/edit/<?= (int)$c['id'] ?>" class="text-slate-600 hover:underline text-xs ml-2">Edit</a>
          <form method="POST" action="<?= $base ?>/service-customers/delete/<?= (int)$c['id'] ?>" class="inline" onsubmit="return confirm('Delete this customer?');">
            <?= CsrfHelper::getField() ?>
            <button class="text-red-600 hover:underline text-xs ml-2">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($customers)): ?>
      <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No service customers yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  <?= renderPagination($page, $totalPages, $base . '/service-customers', ['q' => $_GET['q'] ?? '']) ?>
</div>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
