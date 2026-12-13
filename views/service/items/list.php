<?php $org = Tenant::current(); $base = '/' . $org['slug']; require __DIR__ . '/../../layouts/header.php'; require_once __DIR__ . '/../../shared/row-menu.php';
$stockText = fn(float $q) => rtrim(rtrim(number_format($q, 3, '.', ''), '0'), '.') ?: '0';
?>

<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
  <h1 class="text-xl font-semibold text-slate-900 whitespace-nowrap">Service Items</h1>
  <div class="flex flex-wrap gap-2">
    <a href="<?= $base ?>/service-items/scan" class="bg-white border border-slate-300 text-slate-700 text-sm font-medium px-4 py-2.5 md:py-2 rounded hover:bg-slate-50 whitespace-nowrap">📷 Scan Menu</a>
    <a href="<?= $base ?>/service-items/bulkImport" class="bg-white border border-slate-300 text-slate-700 text-sm font-medium px-4 py-2.5 md:py-2 rounded hover:bg-slate-50 whitespace-nowrap">Bulk Import</a>
    <a href="<?= $base ?>/service-items/new" class="bg-indigo-600 text-white text-sm font-medium px-4 py-2.5 md:py-2 rounded hover:bg-indigo-700 whitespace-nowrap">+ New Service Item</a>
  </div>
</div>

<form method="POST" action="<?= $base ?>/service-items/bulk-delete" id="bulkDeleteForm">
  <?= CsrfHelper::getField() ?>

  <!-- "Select all ₹0.00 items" / "Select all 0% GST items" exist specifically for
       cleaning up a bulk import whose column names didn't match or whose GST%
       column was left blank (every such row landing at ₹0.00 or 0% GST) without
       hunting through rows one by one — same pattern as the TradeERP Products
       list. Scoped to the current page only. Two submit buttons share this one
       form (ids[] + CSRF) via formaction, routing to different controller actions.
       The list is drawn twice (phone cards + desktop table); only the visible set counts and is submitted. -->
  <div class="flex flex-wrap items-center gap-x-3 gap-y-2 mb-3 bg-white rounded-lg border border-slate-200 px-4 py-2.5 text-sm">
    <label class="flex items-center gap-2 font-medium text-slate-700 min-h-9">
      <input type="checkbox" id="selectAll" onchange="toggleAll(this)" class="w-5 h-5 md:w-4 md:h-4"> Select all on this page
    </label>
    <button type="button" onclick="selectZeroPrice()" class="text-indigo-600 hover:underline min-h-9">Select all ₹0.00 items</button>
    <button type="button" onclick="selectZeroGst()" class="text-indigo-600 hover:underline min-h-9">Select all 0% GST items</button>
    <span class="text-slate-400 hidden sm:inline">·</span>
    <span id="selectedCount" class="text-slate-500">0 selected</span>
    <div class="md:ml-auto flex w-full md:w-auto items-center gap-1.5">
      <select name="gst_percent" class="text-sm md:text-xs border border-slate-300 rounded px-2 py-2.5 md:px-1.5 md:py-1.5">
        <option value="0">0%</option><option value="5">5%</option><option value="6">6%</option><option value="12">12%</option><option value="18">18%</option><option value="28">28%</option>
      </select>
      <button type="submit" formaction="<?= $base ?>/service-items/bulkSetGst" formnovalidate id="setGstBtn" disabled
              class="bg-indigo-600 disabled:bg-slate-300 text-white text-sm md:text-xs font-medium px-3 py-2.5 md:py-1.5 rounded hover:bg-indigo-700">Set GST% for Selected</button>
      <button type="submit" id="deleteSelectedBtn" disabled
              onclick="return confirm('Delete ' + visibleChecks().filter(c => c.checked).length + ' selected service item(s)? This cannot be undone.');"
              class="bg-red-600 disabled:bg-slate-300 text-white text-sm md:text-xs font-medium px-3 py-2.5 md:py-1.5 rounded hover:bg-red-700">Delete Selected</button>
    </div>
  </div>

  <!-- Phone: one card per item. Tap the card to edit; the box on the left is for bulk actions. -->
  <div class="md:hidden space-y-2.5">
    <?php foreach ($items as $i): $isStock = ($i['item_type'] ?? 'SERVICE') === 'STOCK'; $q = (float)($i['stock_qty'] ?? 0); ?>
    <div class="flex items-stretch bg-white rounded-2xl border border-slate-200 shadow-sm">
      <label class="flex w-12 shrink-0 items-center justify-center rounded-l-2xl" aria-label="Select <?= h($i['name']) ?>">
        <input type="checkbox" name="ids[]" value="<?= (int)$i['id'] ?>" class="row-check w-5 h-5" data-price="<?= (float)$i['price'] ?>" data-gst="<?= (float)$i['gst_percent'] ?>" onchange="updateCount()">
      </label>
      <a href="<?= $base ?>/service-items/edit/<?= (int)$i['id'] ?>" class="block min-w-0 flex-1 py-3.5 pr-2">
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <div class="font-semibold text-slate-900 truncate"><?= h($i['name']) ?> <?= $i['is_popular'] ? '<span class="text-xs text-amber-500">★</span>' : '' ?></div>
            <div class="mt-0.5 text-xs text-slate-500 truncate"><?= h($i['category'] ?? '') ?: 'No category' ?></div>
          </div>
          <div class="shrink-0 text-base font-bold text-slate-900"><?= formatCurrency((float)$i['price']) ?></div>
        </div>
        <div class="mt-2 flex flex-wrap items-center gap-1.5 text-[11px]">
          <span class="rounded-full bg-slate-100 px-2 py-0.5 font-medium text-slate-600">GST <?= h((string)$i['gst_percent']) ?>%</span>
          <?php if ($i['duration_minutes']): ?><span class="rounded-full bg-slate-100 px-2 py-0.5 font-medium text-slate-600"><?= (int)$i['duration_minutes'] ?> min</span><?php endif; ?>
          <?php if ($isStock): ?><span class="rounded-full px-2 py-0.5 font-medium <?= $q > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' ?>"><?= $stockText($q) ?> in stock</span><?php endif; ?>
        </div>
      </a>
      <div class="flex items-start pr-1 pt-1.5">
        <?= rowMenuStart() ?>
          <?= rowMenuLink($base . '/service-items/edit/' . (int)$i['id'], 'Edit') ?>
          <?= rowMenuButton('deleteOne(' . (int)$i['id'] . ', ' . json_encode($i['name']) . ')', 'Delete', true) ?>
        <?= rowMenuEnd() ?>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($items)): ?><div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-slate-400">No service items yet.</div><?php endif; ?>
    <?php if ($totalPages > 1): ?><div class="bg-white rounded-2xl border border-slate-200"><?= renderPagination($page, $totalPages, $base . '/service-items') ?></div><?php endif; ?>
  </div>

  <!-- Desktop / tablet: the table -->
  <div class="hidden md:block bg-white rounded-lg shadow-sm border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm sticky-actions">
      <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
        <tr><th class="px-4 py-2 w-8"></th><th class="text-left px-4 py-2">Name</th><th class="text-left px-4 py-2">Category</th><th class="text-right px-4 py-2">Price</th><th class="text-right px-4 py-2">Duration</th><th class="text-center px-4 py-2">GST%</th><th class="text-right px-4 py-2">Stock</th><th class="px-4 py-2"></th></tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($items as $i): ?>
        <tr>
          <td class="px-4 py-2">
            <input type="checkbox" name="ids[]" value="<?= (int)$i['id'] ?>" class="row-check" data-price="<?= (float)$i['price'] ?>" data-gst="<?= (float)$i['gst_percent'] ?>" onchange="updateCount()">
          </td>
          <td class="px-4 py-2 font-medium text-slate-900"><?= h($i['name']) ?> <?= $i['is_popular'] ? '<span class="text-xs text-amber-500">★</span>' : '' ?></td>
          <td class="px-4 py-2 text-slate-600"><?= h($i['category'] ?? '') ?></td>
          <td class="px-4 py-2 text-right"><?= formatCurrency((float)$i['price']) ?></td>
          <td class="px-4 py-2 text-right text-slate-500"><?= $i['duration_minutes'] ? $i['duration_minutes'].' min' : '—' ?></td>
          <td class="px-4 py-2 text-center text-slate-500"><?= h((string)$i['gst_percent']) ?>%</td>
          <td class="px-4 py-2 text-right"><?php if (($i['item_type'] ?? 'SERVICE') === 'STOCK'): $q = (float)$i['stock_qty']; ?><span class="text-xs font-medium px-2 py-0.5 rounded-full <?= $q > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' ?>"><?= $stockText($q) ?> in stock</span><?php else: ?><span class="text-slate-300">—</span><?php endif; ?></td>
          <td class="px-4 py-2 text-right whitespace-nowrap">
            <a href="<?= $base ?>/service-items/edit/<?= (int)$i['id'] ?>" class="text-indigo-600 hover:underline text-xs">Edit</a>
            <a href="#" onclick="deleteOne(<?= (int)$i['id'] ?>, <?= h(json_encode($i['name'])) ?>); return false;" class="text-red-600 hover:underline text-xs ml-2">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?>
        <tr><td colspan="8" class="px-4 py-8 text-center text-slate-400">No service items yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
    <?= renderPagination($page, $totalPages, $base . '/service-items') ?>
  </div>
</form>

<form method="POST" action="<?= $base ?>/service-items/bulk-delete" id="oneDeleteForm" class="hidden">
  <?= CsrfHelper::getField() ?><input type="hidden" name="ids[]" id="oneDeleteId" value="">
</form>

<script>
// The list exists twice in the page (cards for phones, table for desktop). Only the set you can see is counted and submitted.
function visibleChecks() { return [...document.querySelectorAll('.row-check')].filter(c => c.offsetParent !== null); }
function deleteOne(id, name) {
  if (!confirm('Delete "' + name + '"? This cannot be undone.')) return;
  document.getElementById('oneDeleteId').value = id;
  document.getElementById('oneDeleteForm').submit();
}
function updateCount() {
  const vis = visibleChecks();
  const checked = vis.filter(c => c.checked).length;
  document.getElementById('selectedCount').textContent = checked + ' selected';
  document.getElementById('deleteSelectedBtn').disabled = checked === 0;
  document.getElementById('setGstBtn').disabled = checked === 0;
  document.getElementById('selectAll').checked = vis.length > 0 && checked === vis.length;
}
function toggleAll(box) {
  visibleChecks().forEach(c => { c.checked = box.checked; });
  updateCount();
}
function selectZeroPrice() {
  visibleChecks().forEach(c => {
    if (parseFloat(c.dataset.price) === 0) c.checked = true;
  });
  updateCount();
}
function selectZeroGst() {
  visibleChecks().forEach(c => {
    if (parseFloat(c.dataset.gst) === 0) c.checked = true;
  });
  updateCount();
}
// Never send the hidden copy of the list with the form.
document.getElementById('bulkDeleteForm').addEventListener('submit', () => {
  document.querySelectorAll('.row-check').forEach(c => { if (c.offsetParent === null) c.disabled = true; });
});
</script>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
