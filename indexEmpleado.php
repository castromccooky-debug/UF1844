<?php

require_once "Comercial.php";
require_once "Repartidor.php";

$empleado1 = new Comercial("Juan", 35, 2500.0, 300.0);
$empleado2 = new Comercial("Manuel", 20, 3000.0, 400.0);
$empleado3 = new Repartidor("María", 22, 2200, "zona 3");
$empleado4 = new Repartidor("Pedro", 30, 2500, "zona 1");


echo "<h2>COMERCIALES</h2>";

$empleado1->mostrarInformacion();
echo "¿Recibe plus? ";
echo $empleado1->plus() ? "Sí" : "No";
echo "<br><br>";
echo "Salario Final de " . $empleado1->getNombre() . ": " . ($empleado1->getSalario() + $empleado1->getComision());
echo "<br><br>";


$empleado2->mostrarInformacion();
echo "¿Recibe plus? ";
echo $empleado2->plus() ? "Sí" : "No";
echo "<br><br>";
echo "Salario Final de " . $empleado2->getNombre() . ": " . ($empleado2->getSalario() + $empleado2->getComision());
echo "<br><br>";

echo "<hr><h2>REPARTIDORES</h2>";

$empleado3->mostrarInformacion();
echo "¿Recibe plus? ";
echo $empleado3->plus() ? "Sí" : "No";
echo "<br><br>";



$empleado4->mostrarInformacion();
echo "¿Recibe plus? ";
echo $empleado4->plus() ? "Sí" : "No";
echo "<br><br>";

?>