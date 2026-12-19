<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Файл %s обновлён, чтобы Apache 2.4 запрещал доступ к нему так же, как Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Не удалось записать файл %s. Он по-прежнему использует синтаксис Apache 2.2, на который Apache 2.4 отвечает ошибкой сервера вместо запрета доступа. Замените его файлом xoops_data/.htaccess из этого выпуска.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Не удалось удалить устаревший ресурс %s. Удалите его вручную или исправьте права доступа к его каталогу и повторите попытку.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Не удалось проверить %s. Проверьте права доступа к файлу и каталогу и повторите попытку.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Архивировать неиспользуемые файлы Bootstrap тем');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Необязательная очистка для xBootstrap5 и xSwatch5. Выбирайте её, только если ваши шаблоны и пользовательские страницы больше не загружают Bootstrap из папок своих тем. Распознанные стандартные файлы будут перемещены в папку восстановления внутри xoops_data. Продолжите, чтобы оставить их на месте.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Папка восстановления: %s. Чтобы восстановить архивированный файл, скопируйте его обратно по соответствующему пути темы.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Не удалось безопасно архивировать %s. Убедитесь, что xoops_data и каталог темы доступны для записи и поддерживают жёсткие ссылки в одной файловой системе.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Очистку %s не удалось завершить. Проверьте сохранённую запись в %s, прежде чем восстанавливать её вручную.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Не удалось прочитать индексы таблицы %1$s из information_schema, поэтому индекс для удаления просроченных токенов входа не удалось проверить или добавить. Проверьте журнал ошибок базы данных и наличие у пользователя базы данных привилегий на эту таблицу, затем повторите попытку; обновление не может завершиться, пока индексы не читаются, даже если вы добавите индекс самостоятельно (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Не удалось добавить в %1$s индекс для удаления просроченных токенов входа. Добавьте его самостоятельно и повторите попытку: %2$s');
