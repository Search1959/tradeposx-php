<?php
/**
 * Small helpers for the phone card lists (ServiceERP lists): the "⋯" menu that holds Edit / Delete so a thumb
 * cannot hit a destructive action by accident, plus the shared status-badge colours.
 *
 *   <?= rowMenuStart() ?>
 *     <?= rowMenuLink($url, 'Edit') ?>
 *     <?= rowMenuDelete($actionUrl, 'Delete this invoice?') ?>
 *   <?= rowMenuEnd() ?>
 *
 * Menu = <details>, so it needs no framework. One small script (printed once) closes it on an outside tap.
 */
if (!function_exists('rowMenuStart')) {
    function rowMenuStart(): string {
        static $scriptDone = false;
        $js = '';
        if (!$scriptDone) {
            $scriptDone = true;
            $js = '<script>document.addEventListener("click",function(e){document.querySelectorAll("details.rm[open]").forEach(function(d){if(!d.contains(e.target))d.removeAttribute("open")})});</script>';
        }
        return $js . '<details class="rm relative shrink-0"><summary class="list-none cursor-pointer select-none w-11 h-11 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-100 active:bg-slate-200 text-xl leading-none" aria-label="More actions">⋯</summary>'
             . '<div class="absolute right-0 top-full z-30 mt-1 w-48 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-lg">';
    }
    function rowMenuEnd(): string { return '</div></details>'; }
    function rowMenuLink(string $href, string $label): string {
        return '<a href="' . h($href) . '" class="flex min-h-11 items-center px-4 text-sm font-medium text-slate-700 hover:bg-slate-50 active:bg-slate-100">' . h($label) . '</a>';
    }
    /** A POST form button (CSRF included) with a confirm() — always last and red. */
    function rowMenuDelete(string $action, string $confirm, string $label = 'Delete'): string {
        return '<form method="POST" action="' . h($action) . '" class="border-t border-slate-100" onsubmit="return confirm(' . h(json_encode($confirm)) . ');">'
             . CsrfHelper::getField()
             . '<button class="flex min-h-11 w-full items-center px-4 text-left text-sm font-medium text-red-600 hover:bg-red-50 active:bg-red-100">' . h($label) . '</button></form>';
    }
    /** A button (no form) that runs JS, for lists that already post their deletes through one shared form. */
    function rowMenuButton(string $onclick, string $label, bool $danger = false): string {
        $cls = $danger ? 'border-t border-slate-100 text-red-600 hover:bg-red-50 active:bg-red-100' : 'text-slate-700 hover:bg-slate-50 active:bg-slate-100';
        return '<button type="button" onclick="' . h($onclick) . '" class="flex min-h-11 w-full items-center px-4 text-left text-sm font-medium ' . $cls . '">' . h($label) . '</button>';
    }
}
