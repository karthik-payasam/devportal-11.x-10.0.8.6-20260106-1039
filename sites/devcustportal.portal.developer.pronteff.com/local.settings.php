<?php
$local_db_enckey = 'cH+jeF831z5Vhe1BT97cC19MvGRJP1Uasw+ByIa+teo=';
putenv('PTLENCKEY=' . $local_db_enckey);
$_ENV['PTLENCKEY'] = $local_db_enckey;
$_SERVER['PTLENCKEY'] = $local_db_enckey;

$memcache_prefix = 'w6k7JVUeLDEsSkFI7cOqBea49eZa1GBu';
$conf['mail_line_endings']="\n";
$conf['drupal_http_request_fails'] = FALSE;
$base_url = 'https://devcustportal.portal.developer:8081';
$GLOBALS['real_base_url'] = 'https://devcustportal.portal.developer:8081';
$GLOBALS['real_base_host'] = 'https://devcustportal.portal.developer.pronteff.com:8081';
$GLOBALS['real_base_path'] = '/';
if (PHP_SAPI !== 'cli') {
	ini_set('session.cookie_path','/');
	ini_set('session.cookie_secure', '1');
}
$cookie_domain = 'developer.pronteff.com';
//$databases['default']['default']['init_commands'] = array('SET NAMES utf8mb4 COLLATE utf8mb4_general_ci');
$databases['default']['default'] = [
  'database' => 'developer_portal_csb',
  'username' => 'root',
  'password' => 'Root@12345',
  'prefix' => '',
  'host' => '127.0.0.1',
  'port' => '3306',
  'driver' => 'mysql',
  'namespace' => 'Drupal\\mysql\\Driver\\Database\\mysql',
  'autoload' => 'core/modules/mysql/src/Driver/Database/mysql/',
  'init_commands' => [
    'set_names' => 'SET NAMES utf8mb4 COLLATE utf8mb4_general_ci',
  ],
];
header('X-Accel-Expires: 1'); // This disables Speed Booster
if (preg_match("/hybridauth/", $_SERVER['REQUEST_URI'])) {
  $conf['cache'] = 0; // This disables page caching on the fly
}

$settings['trusted_host_patterns'] = array(
	'.*');

# Additional platform wide configuration settings.
if (is_readable('/web/config/memcachecfg.php')) {
  include_once('/web/config/memcachecfg.php');
}
