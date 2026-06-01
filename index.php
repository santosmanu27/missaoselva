<?php
require_once 'funcoes.php'; // Liga com o arquivo de contas

$resultadoCalculo = null;
$resultadoFase = null;

// Se clicou no botão do formulário...
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['rm'])) {
    $rm = intval($_POST['rm']);
    
    // 1. Calcula tudo baseado no RM
    $recursosIniciais = calcularRecursosIniciais($rm);
    
    // 2. Salva no arquivo JSON (Transforma a lista em texto e guarda)
    file_put_contents('dados/missão.json', json_encode($recursosIniciais, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    // 3. Lê o arquivo JSON que acabou de salvar
    $dadosDoJson = json_decode(file_get_contents('dados/missão.json'), true);
    
    // 4. Roda o desafio da montanha usando o JSON
    $resultadoCalculo = $dadosDoJson; 
    $resultadoFase = processarFaseMontanha($dadosDoJson);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fase Montanha</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <div class="container">
        
        <?php if (!$resultadoCalculo): ?>
            <h2>Regras de Geração dos Recursos</h2>
            <form method="POST" action="">
                <label>Digite o número do RM:</label>
                <input type="number" name="rm" placeholder="Ex: 3183" required>
                <button type="submit">Calcular</button>
            </form>

        <?php else: ?>
            <h2>Resultados para o RM: <?= $resultadoCalculo['rm'] ?></h2>

            <div class="resultado">
                <h3>1. Recursos Iniciais:</h3>
                <p>Energia: <?= round($resultadoCalculo['recursos']['energia'],0) ?></p>
                <p>Água: <?= round($resultadoCalculo['recursos']['agua'],0) ?></p>
                <p>Combustível: <?= round($resultadoCalculo['recursos']['combustivel'],0) ?></p>
            </div>
            
            <div class="resultado">
                <h3>2. Recursos Gastos na montanha:</h3>
                <p>Energia: <?= $resultadoFase['energia_montanha'] ?></p>
                <p>Água: <?= $resultadoFase['agua_montanha'] ?></p>
                <p>Combustível: <?= $resultadoFase['combustivel_montanha'] ?></p>
            </div>



            <div class="resultado resultado-montanha">
                <h3>3. Resultado da Fase Montanha:</h3>
                <p>Cenário: <?= $resultadoCalculo['fase']['nome'] ?></p>
                <p><strong>Status: <?= $resultadoFase['status'] ?></strong></p>
                <p>Energia Restante: <?= $resultadoFase['energia_final'] ?></p>
                <p>Água Restante: <?= round($resultadoFase['agua_final'],0) ?></p>
                <p>Combustível Restante: <?= round($resultadoFase['combustivel_final'],0) ?></p>

                <?php if (!empty($resultadoFase['alertas'])): ?>
                    <div class="alerta-container">
                        <?php foreach ($resultadoFase['alertas'] as $alerta): ?>
                            <p> <?= $alerta ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="btn-container">
                <a href="index.php" class="btn-novo-rm">Calcular Novo RM</a>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>