<?php

$a = ["server", "code", "bug", "database"];
$b = ["dead", "weird", "ok?", "???"];

echo $a[rand(0,3)] . " is " . $b[rand(0,3)];

?>