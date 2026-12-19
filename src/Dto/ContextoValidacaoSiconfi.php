<?php

declare(strict_types=1);

namespace RankingSiconfi\Showcase\Dto;

/**
 * Contexto imutável de execução para avaliação de regras SICONFI.
 *
 * @param  array<int, array<string, mixed>>  $saldosMsc
 * @param  array<string, string>  $catalogoPcasp  Mapa conta_estrutural => natureza ('D', 'C', 'C/D')
 */
readonly class ContextoValidacaoSiconfi
{
    public function __construct(
        public int $tenantId,
        public string $esfera,
        public int $exercicio,
        public int $periodo,
        public array $saldosMsc = [],
        public array $catalogoPcasp = [],
    ) {}
}
