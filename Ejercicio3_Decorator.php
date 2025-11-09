<?php
// Interfaz Componente
interface Personaje {
    public function obtenerAtaque(): int;
    public function obtenerDescripcion(): string;
}

// Componentes Concretos (Personajes base)
class Guerrero implements Personaje {
    public function obtenerAtaque(): int {
        return 5; // Ataque base del guerrero
    }
    public function obtenerDescripcion(): string {
        return "Guerrero básico";
    }
}

class Mago implements Personaje {
    public function obtenerAtaque(): int {
        return 3; // Ataque base del mago
    }
    public function obtenerDescripcion(): string {
        return "Mago básico";
    }
}

// Decorador Base
abstract class ArmaDecorador implements Personaje {
    protected $personaje;

    public function __construct(Personaje $personaje) {
        $this->personaje = $personaje;
    }

    // Los decoradores deben delegar las llamadas a su objeto envuelto
    abstract public function obtenerAtaque(): int;
    abstract public function obtenerDescripcion(): string;
}

// Decoradores Concretos (Armas)
class EspadaDecorador extends ArmaDecorador {
    public function obtenerAtaque(): int {
        // Añade ataque extra al ataque base del personaje
        return $this->personaje->obtenerAtaque() + 10;
    }
    public function obtenerDescripcion(): string {
        // Añade la descripción del arma a la descripción del personaje
        return $this->personaje->obtenerDescripcion() . ", con Espada de Acero";
    }
}

class ArcoDecorador extends ArmaDecorador {
    public function obtenerAtaque(): int {
        return $this->personaje->obtenerAtaque() + 7;
    }
    public function obtenerDescripcion(): string {
        return $this->personaje->obtenerDescripcion() . ", con Arco Largo";
    }
}

// Uso
$guerreroBase = new Guerrero();
echo "Base: " . $guerreroBase->obtenerDescripcion() . " | Ataque: " . $guerreroBase->obtenerAtaque() . "\n";

// Guerrero con una espada
$guerreroConEspada = new EspadaDecorador($guerreroBase);
echo "Decorado 1: " . $guerreroConEspada->obtenerDescripcion() . " | Ataque: " . $guerreroConEspada->obtenerAtaque() . "\n";

// Mago con un arco
$magoBase = new Mago();
$magoConArco = new ArcoDecorador($magoBase);
echo "Decorado 2: " . $magoConArco->obtenerDescripcion() . " | Ataque: " . $magoConArco->obtenerAtaque() . "\n";

// Se puede armar varias veces
$guerreroFull = new ArcoDecorador(new EspadaDecorador($guerreroBase));
echo "**Full Decorado**: " . $guerreroFull->obtenerDescripcion() . " | Ataque: " . $guerreroFull->obtenerAtaque() . "\n";