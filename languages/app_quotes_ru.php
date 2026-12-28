<?php

$dictionary = array(
	'APP_QUOTES_DATA_IMPORT' => 'Импорт данных',
	'APP_QUOTES_RECORDS_IMPORTED' => 'Импортировано записей',
	'APP_QUOTES_FILE_FORMAT_HINT' => 'Формат файла (TXT, unicode — одна цитата на строку):',
	'APP_QUOTES_DATA_FILE' => 'Файл данных:',
	'APP_QUOTES_BODY' => 'Текст',
	'APP_QUOTES_USAGE' => 'Использование:',
	'APP_QUOTES_USAGE_RANDOM' => '(случайная цитата)',
	'APP_QUOTES_USAGE_ORDERED' => '(по порядку)',
	'APP_QUOTES_PAGES' => 'Страницы:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
