<?php

error_reporting(E_ALL);
ini_set('display_errors', 'on');
ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');
header('Content-Type: text/html; charset=UTF-8');

/* PHP+MySQL összekapcsolás és database select */

$time_start = microtime(true);

$config['user'] = 'go_select';
$config['password'] = 'amigo';
$config['db'] = 'go_latest';
$config['host'] = 'mysql-amigo.ebi.ac.uk';
$config['port'] = 4085;

$MySQLiLink = mysqli_init();

if (!mysqli_real_connect( $MySQLiLink, $config['host'], $config['user'], $config['password'], $config['db'], $config['port'])) {
    die('Connect Error (' . mysqli_connect_errno() . ') ' . mysqli_connect_error());
}

?>