<?php
header('Content-Type: application/json');

$dados = json_decode(file_get_contents('php://input'), true);

$arquivo = '../respostas.json';

// Lê as respostas existentes
$respostasExistentes = [];
if (file_exists($arquivo)) {
    $respostasExistentes = json_decode(file_get_contents($arquivo), true);
    if (!is_array($respostasExistentes)) {
        $respostasExistentes = [];
    }
}

// Adiciona a nova resposta
$respostasExistentes[] = $dados;

// Salva o JSON de volta
file_put_contents($arquivo, json_encode($respostasExistentes, JSON_PRETTY_PRINT));

echo json_encode(['status' => 'sucesso']);
?>