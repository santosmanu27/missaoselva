<?php
// Cria a pasta dados se ela não existir
if (!is_dir('dados')) { mkdir('dados', 0777, true); }

// 1. FUNÇÃO QUE CALCULA OS RECURSOS INICIAIS
function calcularRecursosIniciais($rm) {
    $energia = (int) round($rm / 2);              // Energia = metade do RM
    $agua = $energia * 0.15;                      // Água = 15% da energia
    $combustivel = ($energia * 0.10) + ($agua * 0.40); // Combustível = fórmula do professor

    // Monta o molde exato que o professor pediu para o JSON
    return [
        "rm" => $rm,
        "recursos" => [
            "energia" => $energia,
            "agua" => round($agua, 2),
            "combustivel" => round($combustivel, 2)
        ],
        "fase" => [
            "nome" => "Montanha",
            "distancia" => 42,
            "altitude" => 1800,
            "dificuldade" => 4
        ]
    ];
}

// 2. FUNÇÃO QUE FAZ A VIAGEM DA MONTANHA
function processarFaseMontanha($dadosJson) {
    // Pega os valores que estavam guardados no JSON
    $energia = $dadosJson['recursos']['energia'];
    $agua = $dadosJson['recursos']['agua'];
    $combustivel = $dadosJson['recursos']['combustivel'];

    // Conta de quanto a montanha gasta
    $gastoEnergia = 42 * 4 * 2;   // Distancia (42) x Dificuldade (4) x 2
    $gastoAgua = 42 * 3;          // Distancia (42) x 3
    $gastoCombustivel = (1800 / 100) * 12; // (Altitude / 100) x 12

    // Diminui o que tinha pelo que gastou
    $energiaFinal = $energia - $gastoEnergia;
    $aguaFinal = $agua - $gastoAgua;
    $combustivelFinal = $combustivel - $gastoCombustivel;

    $status = "MISSÃO CONCLUÍDA COM SUCESSO";
    $alertas = [];

    // REGRA 3: Combustível acabou? MISSÃO FALHOU
    if ($combustivelFinal < 0) {
        $status = "MISSÃO FALHOU";
        $combustivelFinal = 0;
    }

    // REGRA 1: Energia final menor que 30% da inicial? Perde 20 pontos
    if ($energiaFinal < ($energia * 0.30)) {
        $energiaFinal -= 20;
        $alertas[] = "Penalidade aplicada: -20 pontos de energia.";
    }

    // REGRA 2: Água final menor que 10? ALERTA DE DESIDRATAÇÃO
    if ($aguaFinal < 10) {
        $alertas[] = "ALERTA DE DESIDRATAÇÃO";
        if ($aguaFinal < 0) { $aguaFinal = 0; } // Não deixa ficar negativo
    }

    if ($energiaFinal < 0) { $energiaFinal = 0; } // Não deixa ficar negativo

    // Cria o texto para salvar no histórico .txt
    $txt = "RM: {$dadosJson['rm']} | Status: $status | Energia: $energiaFinal | Água: $aguaFinal\n";
    file_put_contents('dados/historico.txt', $txt, FILE_APPEND);

    // Devolve os resultados finais mastigados
    return [
        'status' => $status,
        'energia_montanha' => round($gastoEnergia),
        'agua_montanha' => round($gastoAgua),
        'combustivel_montanha' => round($gastoCombustivel),
        'energia_final' => round($energiaFinal, 2),
        'agua_final' => round($aguaFinal, 2),
        'combustivel_final' => round($combustivelFinal, 2),
        'alertas' => $alertas
    ];
}