<?php
declare(strict_types=1);

class Propietario
{
    public function __construct(
        public string $documento,
        public string $nombre,
        public string $telefono
    ) {}
}

class RegistroMantenimiento
{
    public function __construct(
        public string $fecha,
        public int $kilometraje,
        public string $descripcion,
        public float $costo
    ) {}
}

interface Mantenimiento
{
    public function obtenerTipo(): string;
    public function costoEstandar(): float;
    public function checklist(): array;
}

abstract class Vehiculo implements Mantenimiento
{
    private array $historial = [];

    public function __construct(
        public string $placa,
        public string $marca,
        public int $anio,
        public int $kilometraje,
        public Propietario $propietario
    ) {}

    public function registrarMantenimiento(RegistroMantenimiento $registro): void
    {
        $this->historial[] = $registro;
        $this->kilometraje = max($this->kilometraje, $registro->kilometraje);
    }

    public function historial(): array
    {
        return $this->historial;
    }
}

class Automovil extends Vehiculo
{
    public function __construct(
        string $placa,
        string $marca,
        int $anio,
        int $kilometraje,
        Propietario $propietario,
        public int $puertas
    ) {
        parent::__construct($placa, $marca, $anio, $kilometraje, $propietario);
    }

    public function obtenerTipo(): string
    {
        return 'Automóvil';
    }

    public function costoEstandar(): float
    {
        return 180000;
    }

    public function checklist(): array
    {
        return ['Aceite', 'Frenos', 'Llantas', 'Luces y batería'];
    }
}

class Motocicleta extends Vehiculo
{
    public function __construct(
        string $placa,
        string $marca,
        int $anio,
        int $kilometraje,
        Propietario $propietario,
        public int $cilindraje
    ) {
        parent::__construct($placa, $marca, $anio, $kilometraje, $propietario);
    }

    public function obtenerTipo(): string
    {
        return 'Motocicleta';
    }

    public function costoEstandar(): float
    {
        return 90000;
    }

    public function checklist(): array
    {
        return ['Aceite', 'Frenos y cadena', 'Llantas', 'Luces y batería'];
    }
}

$propietario = new Propietario('10203040', 'Laura Gómez', '3001234567');

$auto = new Automovil('ABC123', 'Toyota', 2020, 45000, $propietario, 4);
$auto->registrarMantenimiento(
    new RegistroMantenimiento('2026-10-15', 45500, 'Cambio de aceite', 220000)
);
$auto->registrarMantenimiento(
    new RegistroMantenimiento('2026-12-01', 48000, 'Revisión de frenos', 150000)
);

$moto = new Motocicleta('XYZ789', 'Honda', 2022, 12000, $propietario, 150);
$moto->registrarMantenimiento(
    new RegistroMantenimiento('2026-11-20', 11800, 'Ajuste de cadena', 75000)
);

header('Content-Type: text/plain; charset=UTF-8');
$vehiculos = [$auto, $moto];

foreach ($vehiculos as $vehiculo) {
    echo "\n" . $vehiculo->obtenerTipo() . " - {$vehiculo->placa}\n";
    echo "Marca: {$vehiculo->marca} | Año: {$vehiculo->anio}";
    echo " | Kilometraje: {$vehiculo->kilometraje} km\n";
    echo "Propietario: {$vehiculo->propietario->nombre}";
    echo " | Documento: {$vehiculo->propietario->documento}";
    echo " | Teléfono: {$vehiculo->propietario->telefono}\n";
    echo "Costo estándar: $" . number_format($vehiculo->costoEstandar()) . " COP\n";
    echo "Checklist: " . implode(', ', $vehiculo->checklist()) . "\n";

    foreach ($vehiculo->historial() as $registro) {
        echo "Mantenimiento: {$registro->fecha}, {$registro->kilometraje} km";
        echo ", {$registro->descripcion}, $" . number_format($registro->costo) . " COP\n";
    }

    if ($vehiculo instanceof Automovil) {
        echo "Puertas: {$vehiculo->puertas}\n";
    } else {
        echo "Cilindraje: {$vehiculo->cilindraje} cc\n";
    }
}
