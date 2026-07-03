<?php
/**
 * Clase Comercial que hereda de la clase Empleado.
 */
require_once "Empleado.php";

/**
 * Clase Comercial que representa a un empleado comercial.
 */
class Comercial extends Empleado
{ private float $comision;

    /**
     * Constructor de la clase Comercial.
     * @param string $nombre
     * @param int $edad
     * @param float $salario
     * @param float $comision
     */
    public function __construct($nombre, $edad, $salario, $comision)
    {
        parent::__construct($nombre, $edad, $salario);
        $this->comision = $comision;
    }

    /**
     * Devuelve la comisión del empleado comercial.
     * @return float
     */
    public function getComision(): float
    {
        return $this->comision;
    }

    /**
     * Establece o modifica la comisión del empleado comercial.
     * @param float $comision
     */
    public function setComision(float $comision): void
    {
        $this->comision = $comision;
    }

    /**
     * Muestra la información del empleado comercial.
     */
    public function mostrarInformacion()
    {
        parent::mostrarInformacion();
        echo "Comisión: " . $this->comision . " €<br>";
    }

/**
     * Aplica un plus salarial al empleado comercial si cumple con los requisitos.
     * @return bool
     */
    public function plus()
    {
        if ($this->edad > 30 && $this->comision > 200) {
            $this->salario += self::PLUS;
            return true;
        }
        return false;
    }
}

?>