<?php
require 'vendor/autoload.php'; // Cargar Composer

use Tinify\Tinify;

Tinify::setKey(getenv('TINIFY_API_KEY'));
?>
