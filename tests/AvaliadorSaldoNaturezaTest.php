<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Dto/ContextoValidacaoSiconfi.php';
require_once __DIR__ . '/../src/Dto/ResultadoRegraSiconfi.php';
require_once __DIR__ . '/../src/Contracts/AvaliadorRegraSiconfiInterface.php';
require_once __DIR__ . '/../src/Evaluators/AvaliadorAbstratoSiconfi.php';
require_once __DIR__ . '/../src/Evaluators/AvaliadorSaldoNatureza.php';

use PHPUnit\Framework\TestCase;
use RankingSiconfi\Showcase\Dto\ContextoValidacaoSiconfi;
use RankingSiconfi\Showcase\Evaluators\AvaliadorSaldoNatureza;

class AvaliadorSaldoNaturezaTest extends TestCase
{
    public function test_respeita_retificadora_e_detecta_natureza_invertida(): void
    {
        $regras = json_decode(
            file_get_contents(__DIR__ . '/../examples/regras_sinteticas.json'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $contexto = new ContextoValidacaoSiconfi(
            tenantId: 999,
            esfera: 'M',
            exercicio: 2026,
            periodo: 12,
            saldosMsc: [
                [
                    'conta_pcasp' => '1.2.3.8.1.01.00',
                    'saldo_final' => 500.00,
                    'natureza_final' => 'C', // Retificadora: não deve gerar falso positivo
                ],
                [
                    'conta_pcasp' => '1.1.1.1.1.01.00',
                    'saldo_final' => 1200.00,
                    'natureza_final' => 'C', // Ativo invertido: deve gerar 1 ocorrência
                ],
            ],
            catalogoPcasp: [
                '1.1.1.1.1.01.00' => 'D',
                '1.2.3.8.1.01.00' => 'C',
            ],
        );

        $avaliador = new AvaliadorSaldoNatureza();
        $resultado = $avaliador->avaliar($regras[0], $contexto);

        $this->assertSame('inconsistente', $resultado->status);
        $this->assertSame(1, $resultado->qtdOcorrencias());
        $this->assertSame('1.1.1.1.1.01.00', $resultado->ocorrencias[0]['conta_pcasp']);
        $this->assertSame(1200.00, $resultado->valorEncontrado);
    }

    public function test_marca_como_nao_aplicavel_quando_esfera_fora_de_escopo(): void
    {
        $regras = json_decode(
            file_get_contents(__DIR__ . '/../examples/regras_sinteticas.json'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $contextoMunicipal = new ContextoValidacaoSiconfi(
            tenantId: 999,
            esfera: 'M',
            exercicio: 2026,
            periodo: 12,
        );

        $avaliador = new AvaliadorSaldoNatureza();
        $resultado = $avaliador->avaliar($regras[2], $contextoMunicipal);

        $this->assertSame('nao_aplicavel', $resultado->status);
    }
}
