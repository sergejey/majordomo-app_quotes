<?php

$dictionary = array(
	'APP_QUOTES_DATA_IMPORT' => 'Data Import',
	'APP_QUOTES_RECORDS_IMPORTED' => 'Records imported',
	'APP_QUOTES_FILE_FORMAT_HINT' => 'File format (TXT, unicode -- one quote per line):',
	'APP_QUOTES_DATA_FILE' => 'Data file:',
	'APP_QUOTES_BODY' => 'Text',
	'APP_QUOTES_USAGE' => 'Usage:',
	'APP_QUOTES_USAGE_RANDOM' => '(random quote)',
	'APP_QUOTES_USAGE_ORDERED' => '(ordered)',
	'APP_QUOTES_PAGES' => 'Pages:',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
