<?php

$dictionary = array(
	'APP_QUOTES_DATA_IMPORT' => 'Імпорт даних',
	'APP_QUOTES_RECORDS_IMPORTED' => 'Імпортовано записів',
	'APP_QUOTES_FILE_FORMAT_HINT' => 'Формат файлу (TXT, unicode — одна цитата на рядок):',
	'APP_QUOTES_DATA_FILE' => 'Файл даних:',
	'APP_QUOTES_BODY' => 'Текст',
	'APP_QUOTES_USAGE' => 'Використання:',
	'APP_QUOTES_USAGE_RANDOM' => '(випадкова цитата)',
	'APP_QUOTES_USAGE_ORDERED' => '(за порядком)',
	'APP_QUOTES_PAGES' => 'Сторінки:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
