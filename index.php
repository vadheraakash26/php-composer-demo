<?php
require_once "blog.php";
require_once "shop.php";

use shop\Logger;
use blog\Logger as BlogLogger;

$a = new \shop\Logger();
$a->hello();
$b = new \blog\Logger();
$b->hello();
$c = new Logger;
$c->hello();
$d = new BlogLogger;
$d->hello();
