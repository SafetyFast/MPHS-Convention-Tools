<?php
namespace ConventionTools\Core; class Logger{public static function info(string $m):void{error_log('[ConventionTools] '.$m);}}