<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

// 1. Verifica se os dados existem
if (!isset($data['autor']) || !isset($data['texto'])) {
  http_response_code(400);
  echo json_encode(['erro' => 'Dados incompletos.']);
  exit;
}

// 2. Limpa e valida os dados
$autor = strip_tags(trim($data['autor']));
$texto = strip_tags(trim($data['texto']));

// 3. Verifica se os campos estão preenchidos corretamente
if (empty($autor) || empty($texto)) {
  http_response_code(400);
  echo json_encode(['erro' => 'Nome ou texto do acróstico não podem estar vazios.']);
  exit;
}

// 4. Limita o tamanho dos campos
if (strlen($autor) > 50) {
  http_response_code(400);
  echo json_encode(['erro' => 'O nome deve ter no máximo 50 caracteres.']);
  exit;
}

if (strlen($texto) > 1500) {
  http_response_code(400);
  echo json_encode(['erro' => 'O acróstico é muito longo. Limite de 1500 caracteres.']);
  exit;
}

// 5. Arquivo onde os acrósticos são armazenados
$arquivo = 'acrosticos.json';
if (!file_exists($arquivo)) {
  file_put_contents($arquivo, '[]');
}

$acrosticos = json_decode(file_get_contents($arquivo), true);

// 6. Adiciona o novo acróstico
$acrosticos[] = [
  'autor' => $autor,
  'texto' => $texto
];

// 7. Ordena por tamanho de texto (ou critério desejado)
usort($acrosticos, function ($a, $b) {
  return strlen($b['texto']) - strlen($a['texto']);
});

// 8. Salva os 20 melhores
file_put_contents($arquivo, json_encode(array_slice($acrosticos, 0, 20), JSON_PRETTY_PRINT));

// 9. Retorna sucesso
echo json_encode(['mensagem' => 'Acróstico salvo com sucesso!']);