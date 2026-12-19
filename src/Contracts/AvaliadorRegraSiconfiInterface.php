<?php

declare(strict_types=1);

namespace RankingSiconfi\Showcase\Contracts;

use RankingSiconfi\Showcase\Dto\ContextoValidacaoSiconfi;
use RankingSiconfi\Showcase\Dto\ResultadoRegraSiconfi;

interface AvaliadorRegraSiconfiInterface
{
    /**
     * Avalia uma regra parametrizada (CDD) contra o contexto canônico da competência.
     *
     * @param  array<string, mixed>  $regra
     */
    public function avaliar(array $regra, ContextoValidacaoSiconfi $contexto): ResultadoRegraSiconfi;
}
