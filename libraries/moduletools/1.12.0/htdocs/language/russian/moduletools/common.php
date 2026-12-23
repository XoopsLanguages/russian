<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'Поддержка библиотеки GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Версия библиотеки GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Отключено</span> (Миниатюры недоступны)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Включено</span> (Миниатюры доступны)');
$define('_CO_MTOOLS_IMAGEINFO', 'Состояние сервера');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Максимальный допустимый размер POST-запроса (директива post_max_size в php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Максимальный допустимый размер загружаемого файла (директива upload_max_filesize в php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Ограничение памяти (директива memory_limit в php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Мета-версия Downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>ВЫКЛ</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>ВКЛ</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Путь на сервере к корневому каталогу XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Состояние загрузки файлов на сервер: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Информация из ini-файла PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Примечание. Путь загрузки *ДОЛЖЕН* содержать полный путь на сервере к Вашей папке загрузки.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Печать</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Создать PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Ошибка обновления: не удалось переименовать поле \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Ошибка обновления: не удалось добавить новые поля');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Ошибка обновления: не удалось переименовать таблицу \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Не удалось создать столбец в базе данных : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Для этого модуля требуется XOOPS %s+ (установлена версия %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Для этого модуля требуется PHP версии %s+ (установлена версия %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Не удалось удалить теги из модуля Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Папки загрузки удалены');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Не удалось удалить каталог %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Не удалось удалить %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Не удалось загрузить плагин');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Назад к администрированию модуля ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Обзор');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Отказ от ответственности');
$define('_CO_MTOOLS_' . 'LICENSE', 'Лицензия');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Поддержка');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Создать тестовые данные');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Количество записей');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Язык');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Начальное значение (необязательно)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Добавить');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Заменить');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'нет генератора текста для этого языка');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Недопустимые параметры генерации.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Форма недействительна или устарела. Откройте форму заново.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Замена удалит все существующие строки в этих таблицах.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Эти изменения нельзя отменить.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Подтвердить замену');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Создано строк: %d, начальное значение: %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Строки не изменены. Не удалось скопировать образцы загружаемых файлов в %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Сверьте эти завершённые записи файлов с резервной копией, сделанной до импорта, и при необходимости восстановите их: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Набор данных');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'строк');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Импортировать демо-данные');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Экспортировать таблицы в YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Экспортированные файлы хранятся в общедоступной папке модуля и должны содержать только демонстрационные данные.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Метка экспорта (необязательно)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Удалить этот набор данных');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Форма недействительна или устарела. Откройте форму заново.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Удалить можно только локальный экспорт.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Удалить %s вместе с его загруженными файлами?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Импортировать %s? Будут удалены ВСЕ текущие данные модуля. Изменения в таблицах MyISAM нельзя отменить.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Образец использует версию модуля %s. Установлена версия %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'В этом наборе нет загружаемых файлов. Файлы, на которые есть ссылки, могут отсутствовать.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Подтвердить');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Набор данных удалён.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Повторить удаление:');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Импортировать демо-данные (удалит ВСЕ текущие данные)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Вы действительно хотите импортировать демо-данные? (Будут удалены ВСЕ текущие данные)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Демо-данные успешно импортированы');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Строки демо-данных импортированы, но эти папки не удалось скопировать (для копирования файлов требуется веб-мастер): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Экспортировать таблицы в YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Таблицы успешно экспортированы в YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Очистить демо-данные');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Демо-данные очищены');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Вы действительно хотите очистить демо-данные? (Будут удалены ВСЕ текущие данные)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Экспортировать схему БД в YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Схема БД успешно экспортирована в YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ОШИБКА: не удалось экспортировать схему БД в YAML');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Показывать кнопку демо-данных?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Если выбрано «Да», кнопка «Добавить демо-данные» будет видна администратору. При первой установке по умолчанию выбрано «Да».');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Скрыть кнопки импорта');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Показать кнопки импорта');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Не удалось импортировать демо-данные');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Подтвердить');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Просмотр элементов по алфавиту</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Прочее');
$define('_CO_MTOOLS_' . 'ALL', 'Все');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Права доступа');
$define('_CO_MTOOLS_' . 'ACTION', 'Действие');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Действующие права');
$define('_CO_MTOOLS_' . 'BADMIN', 'Управление блоками');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Описание');
$define('_CO_MTOOLS_' . 'CBCENTER', 'По центру посередине');
$define('_CO_MTOOLS_' . 'CBLEFT', 'По центру слева');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'По центру справа');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Слева');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Справа');
$define('_CO_MTOOLS_' . 'SIDE', 'Расположение');
$define('_CO_MTOOLS_' . 'TITLE', 'Заголовок');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Видимый');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Видим в');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Вес');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Права доступа');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Управление блоками');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Управление блоками и группами');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Управление');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Добавить новый блок');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Редактировать блок');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Клонировать блок');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Группы администраторов');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Время кэширования');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Управление блоками');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Обновление выполнено');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Управление шаблонами');
$define('_CO_MTOOLS_' . 'GENERATE', 'Создать');
$define('_CO_MTOOLS_' . 'FILENAME', 'Имя файла');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Миграция');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Папка "%s" существует');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Папка "%s" не существует. Создайте указанную папку с правами CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Показывать кнопку инструментов разработки?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Если выбрано «Да», вкладка «Миграция» и другие инструменты разработки будут видны администратору.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Обратная связь');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'База данных приведена в соответствие с текущей схемой.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Внимание! Эта функция предназначена только для разработчиков. Подтвердите запись файла схемы из текущей базы данных.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Файл текущей схемы записан');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Новая версия: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Доступно</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Недоступно</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Должны быть права ( %d ), а установлены ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Создать папку');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Установить права');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Каталог создан');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Невозможно создать каталог');
$define('_CO_MTOOLS_' . 'PERMSET', 'Права установлены');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Невозможно установить права');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Файл скопирован');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Невозможно скопировать файл');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Настройка ВНЕШНИХ изображений');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Ширина отображения изображения');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Ширина, с которой отображается изображение');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Высота отображения изображения');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Высота, с которой отображается изображение');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Настройка ВНЕШНИХ изображений ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Путь загрузки изображений');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Путь для загрузки изображений');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Размер файла изображения (в байтах)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Максимальный размер файла изображения (в байтах)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Статистика модуля');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Категории:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Элементы');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Оффлайн');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Опубликовано');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Отклонено');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'На проверке');

$define('_CO_MTOOLS_ERROR403', 'Вам не разрешено просматривать эту страницу!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Количество символов, до которого обрезается длинное текстовое поле');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Укажите максимальное количество символов, до которого обрезаются длинные текстовые поля');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Вы действительно хотите удалить этот блок?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Клонировать');
$define('_CO_MTOOLS_CLONE_DSC', 'Клонировать модуль ещё никогда не было так просто! Введите желаемое название и нажмите кнопку отправки!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Клонировать %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Выберите название для нового модуля');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Не используйте специальные символы! <br>Не выбирайте уже существующее имя каталога модуля или имя таблицы базы данных!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ОШИБКА: недопустимое название модуля, попробуйте другое!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ОШИБКА: такое название модуля уже занято, попробуйте другое!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Поздравляем! %s успешно создан!<br>Возможно, Вы захотите внести изменения в языковые файлы.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Внимание: не удалось создать логотип нового модуля. Измените файл assets/images/logo_module.png вручную!');
$define('_CO_MTOOLS_CLONE_FAIL', 'К сожалению, не удалось создать клон. Возможно, нужно временно установить права на запись (CHMOD 777) для папки \'modules\' и повторить попытку.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Создавать разметку Schema в формате JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Разметьте модуль структурированными данными, чтобы поисковые системы лучше понимали содержимое Вашей веб-страницы');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Репозиторий не найден: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Выпущенная версия не найдена: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Не удалось переименовать папку загрузки, переименуйте её вручную');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF для XOOPS не установлен в /class/libraries/vendor/tecnickcom/tcpdf/ <br> Прочтите /docs/readme.txt или перейдите на вкладку «Справка», чтобы узнать, как его получить!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Экспорт не удался, ничего не экспортировано: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Экспорт схемы базы данных недоступен.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Не удалось сохранить права доступа к блоку, а прежние права не удалось восстановить. Проверьте права доступа к блоку.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Не удалось сохранить права доступа к блоку; прежние права сохранены.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Зафиксированные таблицы: %s. Завершённые записи файлов: %s. Повторите копирование папок, которые не удалось скопировать, или восстановите перечисленные данные и файлы из резервной копии, сделанной до импорта. Удалите вновь созданные файлы.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'У модуля нет файла с образцом прав доступа; его права оставлены без изменений.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Пропущено недопустимых строк прав доступа: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Таблицы были изменены без транзакции, потому что %s: при сбое откатить изменения было бы невозможно.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Файл с образцом прав доступа содержит разрешения более чем одного модуля, поэтому он пропущен; права модуля оставлены без изменений.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Не удалось полностью прочитать внешние ключи, ссылающиеся на %s. Проверьте, не затронуло ли удаление строк другие таблицы.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Файл с образцом прав доступа не содержит ни одного действительного разрешения, поэтому он пропущен; права модуля оставлены без изменений.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Часть прав доступа к блокам сохранена, а часть сохранить не удалось; у этих блоков остались прежние права. Проверьте права доступа к блокам.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Блок удалён, но его права доступа не удалось удалить. Проверьте права доступа к блоку.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Файл %s, на который есть ссылка, должен экспортировать веб-мастер.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Имя или расширение файла в %s не допускается. Исправьте ссылку перед экспортом.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Отсутствует файл %s. Поместите файл туда или удалите запись, которая на него ссылается, затем повторите экспорт.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Файл %s находится за пределами папки загрузки модуля. Поместите его в эту папку.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Файл или папка загрузки для %s является ссылкой. Используйте обычный файл и обычную папку.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Место назначения экспорта для %s небезопасно. Проверьте каталог образцов и ссылки в нём.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Невозможно создать папку экспорта для %s. Проверьте права доступа к каталогу и свободное место.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Невозможно прочитать или скопировать %s. Проверьте права доступа к файлу и свободное место.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Контрольная сумма %s изменилась во время экспорта. Дождитесь окончания обновления файлов и повторите попытку.');
