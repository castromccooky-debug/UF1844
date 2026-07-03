<?php
/**
 * Clase abstracta Empleado que representa a un empleado.
 */
abstract class Empleado
{/**
     * nombre del empleado
     * @var 
     */
    protected $nombre;
    /**
     * Edad del empleado
     * @var 
     */
    protected $edad;
    /**
     * Salario del empleado
     * @var 
     */
    protected $salario;
    /**
     * Cantidad del plus salarial.
     * @var int
     */
    const PLUS = 300;

    public function __construct($nombre, $edad, $salario)
    {
    /**
     * Constructor de la clase Empleado
     * @param string $nombre
     * @param int $edad
     * @param float $salario
     */
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->salario = $salario;
    }
    /**
     * Devuelve el nombre del empleado.
     * @return string
     */
    }
    public function getNombre(): string
    {
        return $this->nombre;
    }

/** devuelve la edad del empleado 
 * @return int
 */
    public function getEdad(): int
    {
        return $this->edad;
    }
    /**
     * Devuelve el salario del empleado.
     * @return float
     */
    public function getSalario(): float
    {
        return $this->salario;
    }
    /**
     * Modifica o establece el nombre del empleado.
     * @param string $nombre
     * @return void
     */
    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }
    /**
     * Modifica o establece la edad del empleado.
     * @param int $edad
     * @return void
     */
    public function setEdad(int $edad): void
    {
        $this->edad = $edad;
    }
    /**
     * Modifica o establece el salario del empleado.
     * @param float $salario
     * @return void
     */
    public function setSalario(float $salario): void
    {
        $this->salario = $salario;
    }

     /**
      * Muestra la información del empleado.
      * @return void
      */
     public function mostrarInformacion()
    {
        echo "Nombre: " . $this->nombre . "<br>";
        echo "Edad: " . $this->edad . "<br>";
        echo "Salario: " . $this->salario . " €<br>";
    }

    /**
     * Aplica el plus al salario.
     *
     * @return bool Devuelve true si se aplica el plus y false en caso contrario.
     */
    abstract public function plus();
}

?>