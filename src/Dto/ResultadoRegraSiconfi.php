<?php

declare(strict_types=1);

namespace RankingSiconfi\Showcase\Dto;

/**
 * Resultado imutável produzido por um avaliador CDD.
 */
readonly class ResultadoRegraSiconfi
{
    /**
     * @param  array<int, array<string, mixed>>  $ocorrencias
     */
    public function __construct(
        public string $codigoRegra,
        public string $status,
        public ?float $valorEsperado = null,
        public ?float $valorEncontrado = null,
        public ?float $diferenca = null,
        public array $ocorrencias = [],
    ) {}

    public function qtdOcorrencias(): int
    {
        return count($this->ocorrencias);
    }
}
