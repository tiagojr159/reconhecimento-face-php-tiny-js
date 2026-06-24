<?php
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema de Reconhecimento Facial</title>
  <link rel="icon" href="data:,">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(135deg, #0f172a, #111827 45%, #1f2937); min-height: 100vh; }
    .hero-card { backdrop-filter: blur(10px); background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); }
  </style>
</head>
<body class="text-white">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-10 col-lg-8">
        <div class="hero-card rounded-4 shadow-lg p-4 p-md-5">
          <h1 class="display-6 fw-bold mb-3">Sistema Simples de Reconhecimento Facial</h1>
          <p class="lead text-white-50 mb-4">Cadastre usuários com foto e descritor facial, depois reconheça pela webcam usando face-api.js e PHP.</p>
          <div class="d-grid gap-3 d-sm-flex">
            <a href="cadastro.php" class="btn btn-primary btn-lg px-4">Cadastrar usuário</a>
            <a href="reconhecimento.php" class="btn btn-outline-light btn-lg px-4">Reconhecer usuário</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
