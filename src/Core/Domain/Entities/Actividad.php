<?php
declare(strict_types=1);

namespace Hvac\Core\Domain\Entities;

use Hvac\Shared\Exceptions\ValidationException;
use DateTimeImmutable;

final class Actividad
{
    private ?int $id;
    private Componente $componente;
    private string $descripcion;
    private ?string $estadoPre;
    private ?string $estadoPost;
    private ?array $medicionesAntes;
    private ?array $medicionesDespues;
    private ?array $fotosAntes;
    private ?array $fotosDespues;
    private DateTimeImmutable $createdAt;

    public function __construct(array $data)
    {
        $this->setId($data['id'] ?? null);
        $this->setComponente($data['componente'] ?? null);
        $this->setDescripcion($data['descripcion'] ?? '');
        $this->setEstadoPre($data['estado_pre'] ?? null);
        $this->setEstadoPost($data['estado_post'] ?? null);
        $this->setMedicionesAntes($data['mediciones_antes'] ?? null);
        $this->setMedicionesDespues($data['mediciones_despues'] ?? null);
        $this->setFotosAntes($data['fotos_antes'] ?? null);
        $this->setFotosDespues($data['fotos_despues'] ?? null);
        $this->setCreatedAt($data['created_at'] ?? new DateTimeImmutable());
    }

    // Getters y setters...
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'componente' => $this->componente->toArray(),
            'descripcion' => $this->descripcion,
            'estado_pre' => $this->estadoPre,
            'estado_post' => $this->estadoPost,
            'mediciones_antes' => $this->medicionesAntes,
            'mediciones_despues' => $this->medicionesDespues,
            'fotos_antes' => $this->fotosAntes,
            'fotos_despues' => $this->fotosDespues,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s')
        ];
    }

    // ... resto de setters con validaciones (similar a las entidades anteriores)
}