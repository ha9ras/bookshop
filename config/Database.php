<?php // Singleton: one shared PDO connection
class Database{private static ?PDO $i=null;private function __construct(){}
static function get():PDO{if(!self::$i){$c=require __DIR__.'/config.php';
self::$i=new PDO("mysql:host={$c['host']};dbname={$c['db']};charset=utf8mb4",$c['user'],$c['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}return self::$i;}}
