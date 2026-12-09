<?php
require __DIR__.'/../config/services.php';
foreach($services as $s=>$d) echo $s.'|'.$d['title'].'|'.$d['category'].PHP_EOL;