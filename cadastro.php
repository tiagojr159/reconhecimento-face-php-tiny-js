<?php ?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro</title>
  <link rel="icon" href="data:,">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f5f7fb; }
    .dropzone {
      border: 2px dashed #0d6efd;
      border-radius: 18px;
      background: #fff;
      min-height: 320px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      cursor: pointer;
      transition: .2s ease;
      overflow: hidden;
      position: relative;
    }
    .dropzone.dragover { background: #eaf2ff; border-color: #0a58ca; transform: scale(1.01); }
    .dropzone img { width: 100%; height: 100%; object-fit: cover; display: none; }
    .dropzone.has-image img { display: block; }
    .dropzone.has-image .placeholder { display: none; }
    .placeholder { padding: 24px; color: #495057; }
    .preview-badge { position: absolute; top: 12px; left: 12px; z-index: 2; }
  </style>
</head>
<body>
<div class="container py-4">
  <div class="mb-3"><a href="index.php" class="btn btn-sm btn-outline-secondary">Voltar</a></div>
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="h5 mb-3">Cadastrar usuario</h3>
          <form id="formCadastro">
            <div class="mb-3">
              <label class="form-label">Nome</label>
              <input type="text" class="form-control" name="nome" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Foto do perfil</label>
              <input type="file" id="fotoArquivo" accept="image/*" class="d-none">
              <div id="dropzone" class="dropzone">
                <span class="badge text-bg-primary preview-badge">Arraste e solte</span>
                <div class="placeholder">
                  <div class="fw-semibold mb-2">Solte a foto aqui</div>
                  <div class="text-muted">ou clique para escolher um arquivo</div>
                </div>
                <img id="previewFoto" alt="Pre-visualizacao da foto">
              </div>
            </div>
            <input type="hidden" name="foto">
            <input type="hidden" name="descriptor">
            <button type="button" id="btnGerar" class="btn btn-primary w-100 mb-2" disabled>Gerar descriptor da foto</button>
            <button type="submit" class="btn btn-success w-100" disabled id="btnSalvar">Salvar cadastro</button>
          </form>
          <div id="msg" class="mt-3 small"></div>
        </div>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="alert alert-info mb-3">
            A foto enviada sera usada como imagem de perfil e o reconhecimento sera feito a partir do descriptor gerado dessa imagem.
          </div>
          <div class="alert alert-warning mb-0">
            O arquivo <code>models/face-api/face-api.min.js</code> e os modelos locais precisam existir para o reconhecimento funcionar.
          </div>
          <canvas id="canvas" class="d-none"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
const FACE_API_SCRIPT = 'models/face-api/face-api.min.js';
const FACE_API_MODEL_PATH = 'models/face-api';

const canvas = document.getElementById('canvas');
const form = document.getElementById('formCadastro');
const msg = document.getElementById('msg');
const dropzone = document.getElementById('dropzone');
const previewFoto = document.getElementById('previewFoto');
const fotoArquivo = document.getElementById('fotoArquivo');
const btnGerar = document.getElementById('btnGerar');
const btnSalvar = document.getElementById('btnSalvar');

let imagemCarregada = false;
let faceApiReady = false;

function showMessage(type, text) {
  msg.innerHTML = '<div class="alert alert-' + type + '">' + text + '</div>';
}

function setPreview(src) {
  previewFoto.src = src;
  dropzone.classList.add('has-image');
}

function resetDescriptorState() {
  btnSalvar.disabled = true;
  form.elements.descriptor.value = '';
}

function ensureFaceApiScript() {
  return new Promise((resolve, reject) => {
    if (window.faceapi) {
      resolve();
      return;
    }
    const script = document.createElement('script');
    script.src = FACE_API_SCRIPT;
    script.onload = resolve;
    script.onerror = () => reject(new Error('Arquivo nao encontrado em ' + FACE_API_SCRIPT));
    document.head.appendChild(script);
  });
}

async function loadModels() {
  await ensureFaceApiScript();
  await faceapi.nets.tinyFaceDetector.loadFromUri(FACE_API_MODEL_PATH);
  await faceapi.nets.faceLandmark68Net.loadFromUri(FACE_API_MODEL_PATH);
  await faceapi.nets.faceRecognitionNet.loadFromUri(FACE_API_MODEL_PATH);
  faceApiReady = true;
}

function loadFile(file) {
  if (!file || !file.type.startsWith('image/')) {
    showMessage('danger', 'Envie apenas uma imagem.');
    return;
  }

  const reader = new FileReader();
  reader.onload = () => {
    const img = new Image();
    img.onload = () => {
      const maxSide = 900;
      const scale = Math.min(1, maxSide / Math.max(img.naturalWidth, img.naturalHeight));
      canvas.width = Math.round(img.naturalWidth * scale);
      canvas.height = Math.round(img.naturalHeight * scale);
      const ctx = canvas.getContext('2d');
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

      const compressed = canvas.toDataURL('image/jpeg', 0.85);
      form.elements.foto.value = compressed;
      setPreview(compressed);
      imagemCarregada = true;
      btnGerar.disabled = false;
      resetDescriptorState();
      showMessage('info', 'Imagem carregada. Agora gere o descriptor facial.');
    };
    img.onerror = () => showMessage('danger', 'Nao foi possivel ler a imagem enviada.');
    img.src = reader.result;
  };
  reader.readAsDataURL(file);
}

dropzone.addEventListener('click', () => fotoArquivo.click());
fotoArquivo.addEventListener('change', (e) => loadFile(e.target.files[0]));

dropzone.addEventListener('dragover', (e) => {
  e.preventDefault();
  dropzone.classList.add('dragover');
});

dropzone.addEventListener('dragleave', () => {
  dropzone.classList.remove('dragover');
});

dropzone.addEventListener('drop', (e) => {
  e.preventDefault();
  dropzone.classList.remove('dragover');
  loadFile(e.dataTransfer.files[0]);
});

btnGerar.addEventListener('click', async () => {
  if (!imagemCarregada || !form.elements.foto.value) {
    showMessage('warning', 'Envie uma foto antes de gerar o descriptor.');
    return;
  }

  if (!faceApiReady) {
    showMessage('warning', 'A biblioteca face-api.js ou os modelos ainda nao foram carregados.');
    return;
  }

  try {
    const img = new Image();
    img.src = form.elements.foto.value;
    await new Promise((resolve, reject) => {
      img.onload = resolve;
      img.onerror = reject;
    });

    const detection = await faceapi
      .detectSingleFace(img, new faceapi.TinyFaceDetectorOptions())
      .withFaceLandmarks()
      .withFaceDescriptor();

    if (!detection) {
      showMessage('danger', 'Nenhum rosto detectado na foto. Tente outra imagem.');
      return;
    }

    form.elements.descriptor.value = JSON.stringify(Array.from(detection.descriptor));
    btnSalvar.disabled = false;
    showMessage('success', 'Descriptor gerado com sucesso. Agora voce pode salvar.');
  } catch (error) {
    showMessage('danger', 'Falha ao gerar descriptor: ' + error.message);
  }
});

form.addEventListener('submit', async (e) => {
  e.preventDefault();

  if (!form.elements.descriptor.value) {
    showMessage('warning', 'Primeiro gere o descriptor da foto.');
    return;
  }

  const fd = new FormData(form);
  btnSalvar.disabled = true;
  showMessage('secondary', 'Salvando cadastro...');

  try {
    const res = await fetch('salvar.php', { method: 'POST', body: fd });
    const text = await res.text();
    let data;

    try {
      data = JSON.parse(text);
    } catch {
      throw new Error('Resposta invalida do servidor: ' + text);
    }

    showMessage(data.sucesso ? 'success' : 'danger', data.mensagem);

    if (data.sucesso) {
      form.reset();
      previewFoto.removeAttribute('src');
      dropzone.classList.remove('has-image');
      imagemCarregada = false;
      btnGerar.disabled = true;
      btnSalvar.disabled = true;
      resetDescriptorState();
    } else {
      btnSalvar.disabled = false;
    }
  } catch (error) {
    btnSalvar.disabled = false;
    showMessage('danger', 'Falha ao salvar: ' + error.message);
  }
});

loadModels()
  .then(() => showMessage('info', 'Modelos carregados. Envie uma foto para continuar.'))
  .catch((error) => {
    btnGerar.disabled = true;
    btnSalvar.disabled = true;
    showMessage('warning', 'Nao foi possivel carregar a biblioteca/modelos: ' + error.message);
  });
</script>
</body>
</html>
