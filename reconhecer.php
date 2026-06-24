<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/config/conexao.php';

$input = json_decode(file_get_contents('php://input'), true);
$descriptorAtual = $input['descriptor'] ?? [];

if (!is_array($descriptorAtual) || count($descriptorAtual) !== 128) {
    echo json_encode(['encontrado' => false]);
    exit;
}

function compararFaces($faceAtual, $faceBanco) {
    $soma = 0.0;
    $total = min(count($faceAtual), count($faceBanco));
    for ($i = 0; $i < $total; $i++) {
        $diff = (float)$faceAtual[$i] - (float)$faceBanco[$i];
        $soma += $diff * $diff;
    }
    $distancia = sqrt($soma);
    $similaridade = max(0, min(100, (1 - ($distancia / 1.5)) * 100));
    return [
        'distancia' => $distancia,
        'similaridade' => round($similaridade)
    ];
}

$stmt = $pdo->query('SELECT nome, descriptor FROM usuarios');
$melhor = null;
$melhorSimilaridade = 0;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $faceBanco = json_decode($row['descriptor'], true);
    if (!is_array($faceBanco) || count($faceBanco) !== 128) {
        continue;
    }
    $cmp = compararFaces($descriptorAtual, $faceBanco);
    if ($cmp['similaridade'] > $melhorSimilaridade) {
        $melhorSimilaridade = $cmp['similaridade'];
        $melhor = ['nome' => $row['nome'], 'similaridade' => $cmp['similaridade']];
    }
}

if ($melhor && $melhor['similaridade'] >= 60) {
    echo json_encode([
        'encontrado' => true,
        'nome' => $melhor['nome'],
        'similaridade' => $melhor['similaridade']
    ]);
    exit;
}

echo json_encode(['encontrado' => false]);
