<?php

declare(strict_types=1);

namespace RankingSiconfi\Showcase\Evaluators;

use RankingSiconfi\Showcase\Contracts\AvaliadorRegraSiconfiInterface;
use RankingSiconfi\Showcase\Dto\ContextoValidacaoSiconfi;
use RankingSiconfi\Showcase\Dto\ResultadoRegraSiconfi;

abstract class AvaliadorAbstratoSiconfi implements AvaliadorRegraSiconfiInterface
{
    /**
     * Filtra os saldos da MSC pelos prefixos de conta configurados na regra.
     *
     * @param  array<int, string>  $prefixos
     * @return array<int, array<string, mixed>>
     */
    protected function filtrarSaldosPorPrefixo(ContextoValidacaoSiconfi $contexto, array $prefixos): array
    {
        if ($prefixos === []) {
            return $contexto->saldosMsc;
        }

        return array_values(array_filter($contexto->saldosMsc, static function (array $saldo) use ($prefixos): bool {
            $conta = (string) ($saldo['conta_pcasp'] ?? '');
            foreach ($prefixos as $prefixo) {
                if (str_starts_with($conta, (string) $prefixo)) {
                    return true;
                }
            }

            return false;
        }));
    }

    /**
     * @param  array<string, mixed>  $regra
     */
    protected function conforme(
        array $regra,
        ?float $valorEsperado = null,
        ?float $valorEncontrado = null
    ): ResultadoRegraSiconfi {
        $diferenca = ($valorEsperado !== null && $valorEncontrado !== null)
            ? round($valorEncontrado - $valorEsperado, 2)
            : 0.0;

        return new ResultadoRegraSiconfi(
            codigoRegra: (string) $regra['codigo'],
            status: 'conforme',
            valorEsperado: $valorEsperado,
            valorEncontrado: $valorEncontrado,
            diferenca: $diferenca,
            ocorrencias: [],
        );
    }

    /**
     * @param  array<string, mixed>  $regra
     * @param  array<int, array<string, mixed>>  $ocorrencias
     */
    protected function inconsistente(
        array $regra,
        array $ocorrencias,
        ?float $valorEsperado = null,
        ?float $valorEncontrado = null
    ): ResultadoRegraSiconfi {
        $diferenca = ($valorEsperado !== null && $valorEncontrado !== null)
            ? round($valorEncontrado - $valorEsperado, 2)
            : null;

        return new ResultadoRegraSiconfi(
            codigoRegra: (string) $regra['codigo'],
            status: 'inconsistente',
            valorEsperado: $valorEsperado,
            valorEncontrado: $valorEncontrado,
            diferenca: $diferenca,
            ocorrencias: $ocorrencias,
        );
    }

    /**
     * @param  array<string, mixed>  $regra
     */
    protected function naoAplicavel(array $regra): ResultadoRegraSiconfi
    {
        return new ResultadoRegraSiconfi(
            codigoRegra: (string) $regra['codigo'],
            status: 'nao_aplicavel',
        );
    }
}
