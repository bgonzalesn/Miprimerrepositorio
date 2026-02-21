<?php
// src/Infrastructure/bootstrap.php

use Hvac\Infrastructure\Persistence\Repositories\ComponenteRepositoryMySQL;
use Hvac\Infrastructure\Persistence\Repositories\SistemaRepositoryMySQL;
use Hvac\Core\Application\UseCases\Componente\RegistrarComponenteUseCase;
use Hvac\Core\Application\UseCases\Componente\ObtenerComponenteUseCase;
use Hvac\Core\Application\UseCases\Componente\ListarComponentesUseCase;
use Hvac\Core\Application\UseCases\Componente\ActualizarComponenteUseCase;
use Hvac\Core\Application\UseCases\Componente\EliminarComponenteUseCase;

return [
    'componente' => [
        'repository' => new ComponenteRepositoryMySQL(),
        'useCases' => function($repo) {
            return [
                'registrar' => new RegistrarComponenteUseCase($repo),
                'obtener' => new ObtenerComponenteUseCase($repo),
                'listar' => new ListarComponentesUseCase($repo),
                'actualizar' => new ActualizarComponenteUseCase($repo),
                'eliminar' => new EliminarComponenteUseCase($repo)
            ];
        }
    ],
    // ... otros módulos
];