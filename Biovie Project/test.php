<?php
echo '<pre>';
echo 'PHP SAPI: ' . php_sapi_name() . PHP_EOL;
echo 'PHP VERSION: ' . PHP_VERSION . PHP_EOL;
echo 'XDEBUG LOADED: ' . (extension_loaded('xdebug') ? 'OUI' : 'NON') . PHP_EOL;
echo 'XDEBUG VERSION: ' . (phpversion('xdebug') ?: 'NON') . PHP_EOL;
echo '</pre>';