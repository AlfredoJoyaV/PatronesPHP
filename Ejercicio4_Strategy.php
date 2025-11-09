<?php
// Interfaz Strategy
interface EstrategiaSalida {
    public function mostrarMensaje(string $mensaje): string;
}

// Estrategias Concretas
class SalidaConsola implements EstrategiaSalida {
    public function mostrarMensaje(string $mensaje): string {
        return "SALIDA CONSOLA: " . $mensaje; // Simple retorno para simular salida a consola
    }
}

class SalidaJSON implements EstrategiaSalida {
    public function mostrarMensaje(string $mensaje): string {
        // Formato JSON
        return json_encode(['mensaje' => $mensaje, 'formato' => 'JSON']);
    }
}

class SalidaTXT implements EstrategiaSalida {
    public function mostrarMensaje(string $mensaje): string {
        // Simulación de escritura a archivo TXT
        return "ARCHIVO TXT CREADO: " . $mensaje;
    }
}

// Contexto
class SistemaMensajes {
    private $estrategia;

    public function __construct(EstrategiaSalida $estrategia) {
        $this->estrategia = $estrategia;
    }

    // Permite cambiar la estrategia en tiempo de ejecución
    public function setEstrategia(EstrategiaSalida $estrategia): void {
        $this->estrategia = $estrategia;
    }

    // El contexto delega el trabajo a la estrategia
    public function ejecutarSalida(string $mensaje): string {
        return $this->estrategia->mostrarMensaje($mensaje);
    }
}

// Uso
$mensaje = "¡El sistema ha detectado una anomalía!";

// 1. Salida inicial por Consola
$sistema = new SistemaMensajes(new SalidaConsola());
echo "Estrategia 1: " . $sistema->ejecutarSalida($mensaje) . "\n";

// 2. Cambiar a estrategia JSON
$sistema->setEstrategia(new SalidaJSON());
echo "Estrategia 2: " . $sistema->ejecutarSalida($mensaje) . "\n";

// 3. Cambiar a estrategia TXT
$sistema->setEstrategia(new SalidaTXT());
echo "Estrategia 3: " . $sistema->ejecutarSalida($mensaje) . "\n";