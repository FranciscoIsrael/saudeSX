<?php
header('Content-Type: application/json');

$arquivo = '../respostas.json';
$dadosGrafico = [];

// Inicializa o contador
for ($i = 1; $i <= 10; $i++) {
    $dadosGrafico["q$i"] = ['a' => 0, 'b' => 0, 'c' => 0];
}

// Lê os dados existentes
if (file_exists($arquivo)) {
    $respostas = json_decode(file_get_contents($arquivo), true);

    if (is_array($respostas)) {
        foreach ($respostas as $resposta) {
            for ($i = 1; $i <= 10; $i++) {
                $pergunta = "q$i";
                if (isset($resposta[$pergunta]) && isset($dadosGrafico[$pergunta][$resposta[$pergunta]])) {
                    $dadosGrafico[$pergunta][$resposta[$pergunta]]++;
                }
            }
        }
    }
}

echo json_encode($dadosGrafico);
?>