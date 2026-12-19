<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Не удалось прочитать information_schema для проверки таблицы user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Не удалось прочитать information_schema; таблица user_2fa не создана');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Не удалось прочитать таблицу config для проверки настройки twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Не удалось прочитать таблицу configoption для проверки вариантов twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Не удалось прочитать таблицу config; настройка twofactor_mode не добавлена');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Строка настройки twofactor_mode не найдена после добавления');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Не удалось прочитать таблицу configoption; варианты twofactor_mode не добавлены');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Не удалось прочитать таблицу smiles для проверки эмотиконов SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Не удалось проверить настройки редакторов');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Настройки редакторов не добавлены');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Не найдена настройка %s для её вариантов');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Категория настроек %d уже используется другой категорией; настройкам редакторов нужен этот ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Не удалось установить блокировку миграции %s; повторите обновление');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Не удалось снять блокировку миграции %s');
