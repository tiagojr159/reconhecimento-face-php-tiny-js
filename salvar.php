<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/config/conexao.php';

$nome = trim($_POST['nome'] ?? '');
$foto = $_POST['foto'] ?? '';
$descriptor = $_POST['descriptor'] ?? '';

if ($nome === '' || $foto === '' || $descriptor === '') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha nome, foto e descriptor.']);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO usuarios (nome, foto, descriptor) VALUES (:nome, :foto, :descriptor)');
    $stmt->execute([
        ':nome' => $nome,
        ':foto' => $foto,
        ':descriptor' => $descriptor
    ]);

    echo json_encode(['sucesso' => true, 'mensagem' => 'Usuário cadastrado com sucesso.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao salvar no banco. Verifique a tabela usuarios e a conexão com o MySQL.'
    ]);
}
