<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Готовность XOOPS к Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Токен безопасности не совпадает — запрос проигнорирован. Пожалуйста, повторите сканирование и попробуйте снова.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Ни один шаблон не был просканирован — каталог или расширение недопустимы. Ничего не записано; исправьте значение и повторите сканирование.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Готовность к Smarty 5 — результаты сканирования');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Правило');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Уровень');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Совпадение');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Файл');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Число исправлений');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Недоступен для записи — исправьте права на файл для автоматического исправления.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Совместимо с будущим — можно исправить автоматически (допустимо в Smarty 4 и 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Блокер Smarty 4 — не будет скомпилирован. Перенесите PHP-логику в контроллер модуля и передайте результат через assign() либо зарегистрируйте плагин.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Возможна буквальная разметка (например, встроенный JS/ASP) — проверьте; автоматически не исправляется.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Перед переходом на Smarty 5 требуется ручная доработка — автоматически не исправляется.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Сводка готовности к Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Проверено файлов');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Блокеры Smarty 4 (необходимо исправить)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Совместимо с будущим (исправляется автоматически)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Ручная доработка (запланируйте для Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Готовность к Smarty 5 — выполненные исправления');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Резервная копия');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Параметры повторного сканирования');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Запустить сканирование');
define('_XOOPS_SMARTY5_SCANNER_END', 'Завершить сканирование / продолжить');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Режим сканирования');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (предварительные условия для 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Готовность к Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Оба (рекомендуется)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Отметьте «Да» и запустите сканирование, чтобы применить совместимые с будущим автоматические исправления (наследование блоков и date_format). Шаблоны, изменённые пользователем, предварительно сохраняются как *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Запустите сканирование готовности к Smarty 5, прежде чем продолжить обновление.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Обновление не может начаться, пока шаблоны содержат несовместимые со Smarty 4 теги, которые не будут отображаться.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Следующие шаблоны содержат теги &lt;{php}&gt; / &lt;{include_php}&gt;, удалённые в Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Перенесите PHP-логику в контроллер модуля и передайте результат в шаблон через assign() либо зарегистрируйте плагин Smarty. Затем повторите сканирование.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Повторить сканирование');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Я понимаю, что перечисленные выше шаблоны содержат несовместимые со Smarty 4 теги, которые не будут отображаться, и всё равно хочу продолжить.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Продолжить, несмотря на блокеры');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Блокеров не найдено — можно продолжать обновление.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Подготовка шаблонов к Smarty 5</h3>

<p>XOOPS 2.7.x работает на <strong>Smarty 4</strong>. Это сканирование готовности сохраняет работоспособность вашего сайта на Smarty 4 сегодня и одновременно готовит его к будущему движку Smarty 5 — без неприятных сюрпризов потом:</p>
<ul>
<li><strong>Блокеры</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) выделяются красным — их необходимо удалить, прежде чем можно будет начать обновление.</li>
<li><strong>Совместимые с будущим</strong> элементы (наследование блоков, <code>date_format</code>) по запросу исправляются автоматически — с предварительным резервным копированием и тем же результатом на Smarty 4.</li>
<li>Элементы для <strong>ручной доработки</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, локальные форматы дат, нативные модификаторы) указываются для вашего планирования — они никогда не переписываются втихую.</li>
</ul>
EOT,
);
