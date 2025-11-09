<?php
// Interfaz Target (Lo que Windows 10 espera)
interface SistemaOperativo {
    public function abrirDocumento(string $nombreArchivo, string $contenido): string;
}

//Clase Target Concreta (Windows 10)
class Windows10 implements SistemaOperativo {
    public function abrirDocumento(string $nombreArchivo, string $contenido): string {
        return "Windows 10 abre el archivo estándar: **{$nombreArchivo}** con contenido: '{$contenido}'";
    }
}

//Clase Adaptee (Lo que Windows 7 hace, es incompatible directamente)
class Windows7Documento {
    public function procesarVersionAntigua(string $nombre, string $data): string {
        // Lógica de procesamiento de archivo antiguo
        return "Procesando archivo antiguo '{$nombre}' (Versión W7) -> Contenido: {$data}";
    }
}

//Clase Adapter (Permite que el Adaptee use la Interfaz Target)
class AdaptadorWindows7 implements SistemaOperativo {
    private $documentoWindows7;

    public function __construct(Windows7Documento $documentoWindows7) {
        $this->documentoWindows7 = $documentoWindows7;
    }

    // El método que Windows 10 espera
    public function abrirDocumento(string $nombreArchivo, string $contenido): string {
        // Aquí ocurre la 'adaptación' o 'traducción'
        $resultado = $this->documentoWindows7->procesarVersionAntigua($nombreArchivo, $contenido);
        return "Windows 10 usa el **Adaptador** para abrir el archivo. Resultado: {$resultado}";
    }
}

// Uso
$windows10 = new Windows10();
$archivoWord = "Informe.docx";
$contenido = "Datos del informe 2024";

// 1. Abrir archivo estándar (Windows 10 nativo)
echo $windows10->abrirDocumento($archivoWord, $contenido) . "\n";

// 2. Abrir archivo de versión antigua (Windows 7) usando el Adapter
$documentoAntiguo = new Windows7Documento();
$adaptador = new AdaptadorWindows7($documentoAntiguo);

$archivoExcelAntiguo = "Ventas.xlsx";
$contenidoAntiguo = "Datos de Ventas 2010";
echo $adaptador->abrirDocumento($archivoExcelAntiguo, $contenidoAntiguo) . "\n";