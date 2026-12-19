<?php

declare(strict_types=1);

namespace RankingSiconfi\Showcase\Evaluators;

use RankingSiconfi\Showcase\Dto\ContextoValidacaoSiconfi;
use RankingSiconfi\Showcase\Dto\ResultadoRegraSiconfi;

class AvaliadorSaldoNatureza extends AvaliadorAbstratoSiconfi
{
    public function avaliar(array $regra, ContextoValidacaoSiconfi $contexto): ResultadoRegraSiconfi
    {
        $esferas = $regra['esferas_aplicaveis'] ?? [];
        if ($esferas !== [] && ! in_array($contexto->esfera, $esferas, true)) {
            return $this->naoAplicavel($regra);
        }

        $parametros = $regra['parametros'] ?? [];
        $prefixos = $parametros['prefixos_conta'] ?? [];
        $naturezaPadrao = $parametros['natureza_esperada'] ?? null;
        $retificadoras = $parametros['contas_retificadoras'] ?? [];

        $saldos = $this->filtrarSaldosPorPrefixo($contexto, $prefixos);
        if ($saldos === []) {
            return $this->conforme($regra, 0.0, 0.0);
        }

        $ocorrencias = [];
        $somaDivergente = 0.0;

        foreach ($saldos as $saldo) {
            $valorFinal = (float) ($saldo['saldo_final'] ?? 0);
            if ($valorFinal === 0.0) {
                continue;
            }

            $conta = (string) ($saldo['conta_pcasp'] ?? '');
            $naturezaEsperada = $this->resolverNaturezaEsperada(
                $conta,
                $contexto->catalogoPcasp,
                $retificadoras,
                $naturezaPadrao
            );

            if ($naturezaEsperada === null || $naturezaEsperada === 'C/D') {
                continue;
            }

            $naturezaEncontrada = strtoupper((string) ($saldo['natureza_final'] ?? ''));
            $invertidaPorSinal = $naturezaEncontrada === '' && $valorFinal < 0;
            $invertidaPorNatureza = $naturezaEncontrada !== '' && $naturezaEncontrada !== $naturezaEsperada;

            if ($invertidaPorSinal || $invertidaPorNatureza) {
                $somaDivergente += abs($valorFinal);
                $ocorrencias[] = [
                    'conta_pcasp' => $conta,
                    'demonstrativo' => 'MSC',
                    'linha_quadro' => 'Saldo Final',
                    'motivo' => sprintf(
                        'Natureza divergente na conta %s: esperado "%s", encontrado "%s" (saldo %.2f).',
                        $conta,
                        $naturezaEsperada,
                        $naturezaEncontrada ?: 'SINAL_NEGATIVO',
                        $valorFinal
                    ),
                    'dados_contexto' => [
                        'natureza_esperada' => $naturezaEsperada,
                        'natureza_encontrada' => $naturezaEncontrada,
                        'saldo_final' => $valorFinal,
                    ],
                ];
            }
        }

        if ($ocorrencias === []) {
            return $this->conforme($regra, 0.0, 0.0);
        }

        return $this->inconsistente($regra, $ocorrencias, 0.0, round($somaDivergente, 2));
    }

    /**
     * Resolve a natureza esperada respeitando o catálogo PCASP e contas retificadoras.
     *
     * @param  array<string, string>  $catalogo
     * @param  array<int, string>  $retificadoras
     */
    private function resolverNaturezaEsperada(
        string $conta,
        array $catalogo,
        array $retificadoras,
        ?string $naturezaPadrao
    ): ?string {
        if (isset($catalogo[$conta])) {
            return $catalogo[$conta];
        }

        $melhorPrefixo = '';
        $naturezaCatalogo = null;
        foreach ($catalogo as $contaCat => $natureza) {
            if (str_starts_with($conta, $contaCat) && strlen($contaCat) > strlen($melhorPrefixo)) {
                $melhorPrefixo = $contaCat;
                $naturezaCatalogo = $natureza;
            }
        }

        if ($naturezaCatalogo !== null) {
            return $naturezaCatalogo;
        }

        foreach ($retificadoras as $prefixoRetif) {
            if (str_starts_with($conta, (string) $prefixoRetif)) {
                return $naturezaPadrao === 'D' ? 'C' : ($naturezaPadrao === 'C' ? 'D' : $naturezaPadrao);
            }
        }

        return $naturezaPadrao;
    }
}
