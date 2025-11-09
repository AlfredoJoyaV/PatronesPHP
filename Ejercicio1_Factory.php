<?php
// Caracteristicas del personaje
interface Personaje {
    public function atacar(): string;
    public function velocidad(): string;
}

// Personaje 1
class Esqueleto implements Personaje {
    public function atacar(): string {
        return "El Esqueleto ataca con un golpe debil"; // Lógica de ataque
    }
    public function velocidad(): string {
        return "Velocidad: Lenta"; // Lógica de velocidad
    }
}
// personaje 2
class Zombi implements Personaje {
    public function atacar(): string {
        return "El Zombi muerde con un daño critico"; // Lógica de ataque
    }
    public function velocidad(): string {
        return "Velocidad: Normal"; // Lógica de velocidad
    }
}

// Creamos el personaje
interface PersonajeFactory {
    public function crearPersonaje(): Personaje;
}

// Personaje Esqueleto creado
class EsqueletoFactory implements PersonajeFactory {
    public function crearPersonaje(): Personaje {
        return new Esqueleto();
    }
}
// Personaje Zombi creado
class ZombiFactory implements PersonajeFactory {
    public function crearPersonaje(): Personaje {
        return new Zombi();
    }
}

// Nivel del juego
class NivelJuego {
    public function iniciar(string $nivel): void {
        if ($nivel === 'facil') {
            $factory = new EsqueletoFactory();
        } elseif ($nivel === 'dificil') {
            $factory = new ZombiFactory();
        } else {
            throw new \InvalidArgumentException("Nivel no valido");
        }

        $personaje = $factory->crearPersonaje();
        echo "Nivel **" . $nivel . "**: Personaje creado: " . get_class($personaje) . "\n";
        echo $personaje->atacar() . "\n";
        echo $personaje->velocidad() . "\n";
    }
}


$juego = new NivelJuego();
$juego->iniciar('facil');
$juego->iniciar('dificil');