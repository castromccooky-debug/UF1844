<?php
/**
 * Clase Repartidor que hereda de la clase Empleado.
 */
require_once "Empleado.php";

/**
 * Clase Repartidor que representa a un empleado repartidor.
 */
class Repartidor extends Empleado
{ private string $zona;

    /**
     * Constructor de la clase Repartidor.
     * @param string $nombre
     * @param int $edad
     * @param float $salario
     * @param string $zona
     */
    public function __construct($nombre, $edad, $salario, $zona)
    {
        parent::__construct($nombre, $edad, $salario);
        $this->zona = $zona;
    }

    /**
     * Devuelve la zona del empleado repartidor.
     * @return string
     */
    public function getZona(): string
    {
        return $this->zona;
    }

    /**
     * Establece o modifica la zona del empleado repartidor.
     * @param string $zona
     */
    public function setZona(string $zona): void
    {
        $this->zona = $zona;
    }

    /**
     * Muestra la información del empleado repartidor.
     */
    public function mostrarInformacion()
    {
        parent::mostrarInformacion();
        echo "Zona: " . $this->zona . "<br>";
    }

/**
     * Aplica un plus salarial al empleado repartidor si cumple con los requisitos.
     * @return bool
     */
     public function plus()
    {
        if ($this->edad < 25 && $this->zona === "zona 3") {
            $this->salario += self::PLUS;
            return true;
        }
        return false;
    }
}

?>