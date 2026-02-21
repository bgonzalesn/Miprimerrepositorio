<?php
declare(strict_types=1);

namespace Hvac\Core\Application\UseCases\Tecnico;

use Hvac\Core\Domain\Repositories\TecnicoRepositoryInterface;
use Hvac\Shared\Exceptions\NotFoundException;

final class BuscarPorDocumentoUseCase
{
    public function __construct(
        private TecnicoRepositoryInterface $tecnicoRepository
    ) {}

    public function execute(string $documento): array
    {
        $tecnico = $this->tecnicoRepository->buscarPorDocumento($documento);
        if (!$tecnico) {
            throw new NotFoundException("Técnico con documento {$documento} no encontrado");
        }
        return $tecnico->toArray();
    }
}