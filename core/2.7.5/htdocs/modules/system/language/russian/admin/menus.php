<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Менеджер меню');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Назад к списку меню');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Просмотр категории');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Советы:</strong><ul><li>Используйте в качестве заголовков языковые константы (например, MENUS_HOME), чтобы их можно было перевести.</li><li>Создайте собственный файл menus.php в папке вашего языка, чтобы переопределить значения констант.</li><li>Перетаскивайте пункты, чтобы изменить порядок. Поддерживается вложенность до 3 уровней.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Активно');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Включено');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Отключено');
define('_AM_SYSTEM_MENUS_SAVED', 'Успешно сохранено');
define('_AM_SYSTEM_MENUS_DELETED', 'Успешно удалено');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Порядок сохранён');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Список категорий');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Список пунктов');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Добавить категорию');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Редактировать категорию');
define('_AM_SYSTEM_MENUS_DELCAT', 'Удалить категорию');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Название категории');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Здесь можно использовать имя языковой константы (например, MENUS_HOME), чтобы подпись можно было перевести.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Префикс (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Необязательная разметка, отображаемая перед названием категории, например значок Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Суффикс (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Необязательная разметка, отображаемая после названия категории.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Ссылка самой категории, например «index.php» или абсолютный URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Цель ссылки');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Позиция');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Вы действительно хотите удалить категорию «%s» и все её пункты?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Добавить пункт');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Редактировать пункт');
define('_AM_SYSTEM_MENUS_DELITEM', 'Удалить пункт');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Название пункта');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Здесь можно использовать имя языковой константы, чтобы подпись можно было перевести.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Префикс (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Необязательная разметка, отображаемая перед названием пункта, например значок Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Суффикс (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Необязательная разметка, отображаемая после названия пункта. Поддерживает метку-заполнитель <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Цель ссылки');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Позиция');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Родительский пункт');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Категория');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Вы действительно хотите удалить пункт «%s» и его подпункты?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'То же окно');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Новое окно');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Группы, которые могут видеть эту категорию');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Пользователям нужен доступ к категории, прежде чем станет видим любой из её пунктов.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Группы, которые могут видеть этот пункт');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Права на пункты проверяются после права на родительскую категорию.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Изменения меню сохранены, но права групп сохранить не удалось. Проверьте, какие группы имеют доступ.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Категория не найдена');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Защищённую категорию нельзя удалить');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Невозможно активировать: категория неактивна');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Пункт не найден');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Защищённый пункт нельзя удалить');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Выбран недопустимый родительский пункт');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Невозможно задать родителя: возникнет циклическая ссылка');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Превышена максимальная глубина вложенности (3 уровня)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Невозможно активировать: родительский пункт неактивен');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'В этой категории нет пунктов подменю.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Включите этот пункт, прежде чем редактировать его');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Включите этот пункт, прежде чем удалять его');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
