<?php

$name = "james";
$name = null;

$age = null;

echo "Name : ";
echo $name;
echo "\n";

echo "Age : ";
echo $age;
echo "\n";

echo "Is Name Null? : ";
var_dump(is_null($name));
echo "\n";

$james = "james";
unset($james);

$james = "james";
$james = null;

echo "Is James Set? : ";
var_dump(isset($james));

?>