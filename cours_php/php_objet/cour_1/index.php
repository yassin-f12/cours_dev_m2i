<?php
require_once 'Robot.php';

$robot1 = new Robot('Bender', '100cm', 'blanc');
$robot2 = new Robot('C3P0', '90cm', 'noir');

$robot1->calc(10, 20);

echo "<br>";
$robot2->sayHello();
$robot2->robotPresents();

$result = $robot1->testReturn(20, 20);
echo "<p>$result</p>";

$robot1->setNom("I robot");

echo $robot1->getNom();
