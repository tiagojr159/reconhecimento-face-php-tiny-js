<?php ?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Reconhecimento</title>
  <link rel="icon" href="data:,">
  <style>
    :root {
      --overlay-bg: rgba(15, 23, 42, 0.2);
      --panel-bg: rgba(255, 255, 255, 0.2);
      --panel-border: rgba(255, 255, 255, 0.25);
      --text-main: #ffffff;
      --text-soft: rgba(255, 255, 255, 0.82);
      --success-bg: rgba(34, 197, 94, 0.22);
      --warning-bg: rgba(245, 158, 11, 0.22);
      --danger-bg: rgba(239, 68, 68, 0.22);
      --info-bg: rgba(56, 189, 248, 0.22);
      --secondary-bg: rgba(148, 163, 184, 0.22);
    }

    * { box-sizing: border-box; }

    html, body {
      margin: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #000;
    }

    .app {
      position: relative;
      width: 100vw;
      height: 100vh;
      background: #000;
      overflow: hidden;
    }

    .camera {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      background: #000;
    }

    .overlay-top {
      position: absolute;
      inset: 0 0 auto 0;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      padding: calc(env(safe-area-inset-top, 0px) + 18px) 18px 0 18px;
      pointer-events: none;
    }

    .back-link,
    .menu-toggle {
      pointer-events: auto;
      border: 1px solid rgba(255, 255, 255, 0.22);
      background: rgba(15, 23, 42, 0.2);
      color: var(--text-main);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-radius: 18px;
      text-decoration: none;
      padding: 12px 16px;
      min-width: 52px;
      min-height: 52px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.18);
      cursor: pointer;
    }

    .back-link {
      font-size: 15px;
      font-weight: 600;
    }

    .menu-toggle {
      flex-direction: column;
      gap: 5px;
    }

    .menu-toggle span {
      display: block;
      width: 20px;
      height: 2px;
      background: #fff;
      border-radius: 10px;
    }

    .drawer {
      position: absolute;
      top: calc(env(safe-area-inset-top, 0px) + 82px);
      right: 18px;
      width: min(320px, calc(100vw - 36px));
      background: var(--overlay-bg);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid var(--panel-border);
      border-radius: 28px;
      padding: 18px;
      color: var(--text-main);
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.24);
      opacity: 0;
      transform: translateY(-12px) scale(0.98);
      pointer-events: none;
      transition: opacity .24s ease, transform .24s ease;
    }

    .drawer.open {
      opacity: 1;
      transform: translateY(0) scale(1);
      pointer-events: auto;
    }

    .drawer h1 {
      margin: 0 0 8px 0;
      font-size: 22px;
      line-height: 1.1;
    }

    .drawer p {
      margin: 0 0 16px 0;
      color: var(--text-soft);
      font-size: 14px;
      line-height: 1.5;
    }

    .menu-actions {
      display: grid;
      gap: 10px;
    }

    .menu-btn {
      width: 100%;
      border: 1px solid rgba(255, 255, 255, 0.18);
      border-radius: 18px;
      padding: 14px 16px;
      color: #fff;
      background: rgba(255, 255, 255, 0.14);
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
    }

    .menu-btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .status {
      margin-top: 16px;
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 22px;
      padding: 14px 16px;
      font-size: 15px;
      line-height: 1.5;
      color: #fff;
    }

    .status.success { background: var(--success-bg); }
    .status.warning { background: var(--warning-bg); }
    .status.danger { background: var(--danger-bg); }
    .status.info { background: var(--info-bg); }
    .status.secondary { background: var(--secondary-bg); }

    .recognized-name {
      color: #22c55e;
      font-size: 30px;
      font-weight: 800;
      line-height: 1.05;
      margin-top: 8px;
    }

    .recognized-score {
      color: rgba(255, 255, 255, 0.92);
      font-size: 15px;
      font-weight: 600;
      margin-top: 8px;
    }

    .scan-pill {
      position: absolute;
      left: 50%;
      bottom: calc(env(safe-area-inset-bottom, 0px) + 24px);
      transform: translateX(-50%);
      width: min(92vw, 520px);
      border-radius: 999px;
      padding: 14px 18px;
      text-align: center;
      color: #fff;
      background: rgba(15, 23, 42, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      box-shadow: 0 22px 44px rgba(0, 0, 0, 0.2);
      font-size: 14px;
      letter-spacing: 0.02em;
    }

    @media (max-width: 640px) {
      .drawer {
        left: 18px;
        right: 18px;
        width: auto;
      }

      .back-link,
      .menu-toggle {
        min-width: 48px;
        min-height: 48px;
        padding: 10px 14px;
      }
    }
  </style>
</head>
<body>
<div class="app">
  <video id="video" class="camera" autoplay muted playsinline webkit-playsinline></video>
  <canvas id="canvas" hidden></canvas>
  <audio id="alertaAudio" preload="auto" src="assets/audio/alerta.mp3"></audio>

  <div class="overlay-top">
    <a href="index.php" class="back-link">Voltar</a>
    <button type="button" id="menuToggle" class="menu-toggle" aria-label="Abrir menu">
      <span></span>
      <span></span>
      <span></span>
    </button>
  </div>

  <aside id="drawer" class="drawer open">
    <h1>Reconhecer usuario</h1>
    <p>Menu flutuante sobre a camera. Use os controles abaixo para ativar a camera e iniciar ou parar o reconhecimento facial.</p>

    <div class="menu-actions">
      <button type="button" id="btnCamera" class="menu-btn">Ativar camera</button>
      <button type="button" id="btnTrocarCamera" class="menu-btn">Usar camera traseira</button>
      <button type="button" id="btnIniciar" class="menu-btn" disabled>Iniciar reconhecimento facial</button>
      <button type="button" id="btnParar" class="menu-btn" disabled>Parar reconhecimento facial</button>
    </div>

    <div id="resultado" class="status info">Modelos carregando...</div>
  </aside>

  <div id="scanPill" class="scan-pill">Aguardando ativacao da camera</div>
</div>

<script>
const FACE_API_SCRIPT = 'models/face-api/face-api.min.js';
const FACE_API_MODEL_PATH = 'models/face-api';
const RECOGNITION_INTERVAL_MS = 2000;
const ALERT_COOLDOWN_MS = 8000;

const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const alertaAudio = document.getElementById('alertaAudio');
const drawer = document.getElementById('drawer');
const menuToggle = document.getElementById('menuToggle');
const resultado = document.getElementById('resultado');
const scanPill = document.getElementById('scanPill');
const btnCamera = document.getElementById('btnCamera');
const btnTrocarCamera = document.getElementById('btnTrocarCamera');
const btnIniciar = document.getElementById('btnIniciar');
const btnParar = document.getElementById('btnParar');

let faceApiReady = false;
let cameraReady = false;
let recognitionTimer = null;
let isRecognizing = false;
let autoMode = false;
let activeStream = null;
let currentFacingMode = 'user';
let lastAnnouncedFullName = '';
let lastAnnouncedAt = 0;

function showResult(type, text) {
  resultado.className = 'status ' + type;
  resultado.innerHTML = text;
}

function showPill(text) {
  scanPill.textContent = text;
}

function getFirstName(fullName) {
  const parts = String(fullName || '')
    .trim()
    .split(/\s+/)
    .filter(Boolean);
  return parts[0] || '';
}

function getFirstAndSecondName(fullName) {
  const parts = String(fullName || '')
    .trim()
    .split(/\s+/)
    .filter(Boolean);
  return parts.slice(0, 2).join(' ');
}

async function playAlertSound() {
  try {
    alertaAudio.currentTime = 0;
    await alertaAudio.play();
  } catch (error) {
  }
}

function speakName(name) {
  if (!('speechSynthesis' in window) || !name) {
    return;
  }

  window.speechSynthesis.cancel();
  const utterance = new SpeechSynthesisUtterance(name);
  utterance.lang = 'pt-BR';
  utterance.rate = 0.95;
  utterance.pitch = 1;
  window.speechSynthesis.speak(utterance);
}

function notifyRecognizedPerson(fullName) {
  const now = Date.now();
  if (fullName === lastAnnouncedFullName && (now - lastAnnouncedAt) < ALERT_COOLDOWN_MS) {
    return;
  }

  lastAnnouncedFullName = fullName;
  lastAnnouncedAt = now;
  playAlertSound();
  speakName(getFirstAndSecondName(fullName));
}

function updateButtons() {
  btnCamera.textContent = cameraReady ? 'Reativar camera' : 'Ativar camera';
  btnTrocarCamera.textContent = currentFacingMode === 'user' ? 'Usar camera traseira' : 'Usar camera frontal';
  btnTrocarCamera.disabled = !faceApiReady;
  btnIniciar.disabled = !(faceApiReady && cameraReady) || autoMode;
  btnParar.disabled = !autoMode;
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

function getUserMediaCompat(constraints) {
  if (navigator.mediaDevices && typeof navigator.mediaDevices.getUserMedia === 'function') {
    return navigator.mediaDevices.getUserMedia(constraints);
  }

  const legacyGetUserMedia =
    navigator.getUserMedia ||
    navigator.webkitGetUserMedia ||
    navigator.mozGetUserMedia ||
    navigator.msGetUserMedia;

  if (!legacyGetUserMedia) {
    const protocol = window.location.protocol;
    const hostname = window.location.hostname;
    const isLocalhost = hostname === 'localhost' || hostname === '127.0.0.1';
    let reason = 'API de camera indisponivel neste navegador.';

    if (protocol !== 'https:' && !isLocalhost) {
      reason = 'Camera bloqueada porque o acesso esta em HTTP por IP local. No celular, use HTTPS ou localhost.';
    }

    throw new Error(reason);
  }

  return new Promise((resolve, reject) => {
    legacyGetUserMedia.call(navigator, constraints, resolve, reject);
  });
}

function stopActiveStream() {
  if (!activeStream) {
    return;
  }
  activeStream.getTracks().forEach((track) => track.stop());
  activeStream = null;
  cameraReady = false;
}

async function bindStream(stream) {
  activeStream = stream;
  video.srcObject = stream;
  await video.play();
  cameraReady = true;
  updateButtons();
  showPill('Camera ativa');
}

async function startCamera() {
  stopActiveStream();

  const preferredConstraints = {
    audio: false,
    video: {
      facingMode: { ideal: currentFacingMode },
      width: { ideal: 1280 },
      height: { ideal: 720 }
    }
  };

  const fallbackConstraints = {
    audio: false,
    video: true
  };

  try {
    const stream = await getUserMediaCompat(preferredConstraints);
    await bindStream(stream);
    return;
  } catch (firstError) {
    const stream = await getUserMediaCompat(fallbackConstraints);
    await bindStream(stream);
  }
}

async function loadModels() {
  await ensureFaceApiScript();
  await faceapi.nets.tinyFaceDetector.loadFromUri(FACE_API_MODEL_PATH);
  await faceapi.nets.faceLandmark68Net.loadFromUri(FACE_API_MODEL_PATH);
  await faceapi.nets.faceRecognitionNet.loadFromUri(FACE_API_MODEL_PATH);
  faceApiReady = true;
  updateButtons();
}

async function recognizeOnce() {
  if (!faceApiReady || !cameraReady || isRecognizing || video.readyState < 2) {
    return;
  }

  isRecognizing = true;
  try {
    showPill('Analisando rosto...');

    const detection = await faceapi
      .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
      .withFaceLandmarks()
      .withFaceDescriptor();

    if (!detection) {
      showResult('warning', 'Nenhum rosto detectado no momento.');
      showPill('Nenhum rosto detectado');
      return;
    }

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);

    const res = await fetch('reconhecer.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        descriptor: Array.from(detection.descriptor)
      })
    });

    const text = await res.text();
    let data;
    try {
      data = JSON.parse(text);
    } catch {
      throw new Error('Resposta invalida do servidor: ' + text);
    }

    if (data.encontrado) {
      const firstName = getFirstName(data.nome);
      const firstAndSecondName = getFirstAndSecondName(data.nome);
      showResult('success',
        '<strong>Usuario encontrado</strong>' +
        '<div class="recognized-name">' + firstName + '</div>' +
        '<div class="recognized-score">Similaridade: ' + data.similaridade + '%</div>'
      );
      showPill('Encontrado: ' + firstName + ' (' + data.similaridade + '%)');
      notifyRecognizedPerson(data.nome);
    } else {
      showResult('warning', 'Usuario nao encontrado.');
      showPill('Usuario nao encontrado');
    }
  } catch (error) {
    showResult('danger', 'Falha no reconhecimento: ' + error.message);
    showPill('Falha no reconhecimento');
  } finally {
    isRecognizing = false;
  }
}

function startAutoRecognition() {
  if (autoMode) {
    return;
  }
  autoMode = true;
  updateButtons();
  showResult('secondary', 'Reconhecimento facial automatico iniciado.');
  showPill('Reconhecimento automatico ativo');
  recognizeOnce();
  recognitionTimer = setInterval(recognizeOnce, RECOGNITION_INTERVAL_MS);
}

function stopAutoRecognition() {
  autoMode = false;
  updateButtons();
  if (recognitionTimer) {
    clearInterval(recognitionTimer);
    recognitionTimer = null;
  }
  showResult('secondary', 'Reconhecimento facial pausado.');
  showPill('Reconhecimento pausado');
}

async function switchCamera() {
  const wasAutoMode = autoMode;
  if (wasAutoMode) {
    stopAutoRecognition();
  }

  currentFacingMode = currentFacingMode === 'user' ? 'environment' : 'user';
  updateButtons();

  try {
    showResult('secondary', 'Trocando camera...');
    showPill('Trocando camera...');
    await startCamera();
    showResult('info', currentFacingMode === 'user'
      ? 'Camera frontal ativa. Agora voce pode iniciar o reconhecimento facial.'
      : 'Camera traseira ativa. Agora voce pode iniciar o reconhecimento facial.');

    if (wasAutoMode) {
      startAutoRecognition();
    }
  } catch (error) {
    currentFacingMode = currentFacingMode === 'user' ? 'environment' : 'user';
    updateButtons();
    showResult('warning', 'Nao foi possivel trocar a camera: ' + error.message);
    showPill('Falha ao trocar camera');
  }
}

menuToggle.addEventListener('click', () => {
  drawer.classList.toggle('open');
});

btnCamera.addEventListener('click', async () => {
  try {
    showResult('secondary', 'Solicitando acesso a camera...');
    showPill('Solicitando camera...');
    await startCamera();
    showResult('info', 'Camera ativa. Agora voce pode iniciar o reconhecimento facial.');
  } catch (error) {
    cameraReady = false;
    updateButtons();
    showResult('warning', 'Nao foi possivel abrir a camera: ' + error.message + '. Se estiver acessando por algo como 192.168.x.x em HTTP, a camera sera bloqueada no celular.');
    showPill('Camera indisponivel');
  }
});

btnTrocarCamera.addEventListener('click', async () => {
  await switchCamera();
});

btnIniciar.addEventListener('click', () => {
  if (!faceApiReady) {
    showResult('warning', 'A biblioteca face-api.js ou os modelos ainda nao foram carregados.');
    return;
  }

  if (!cameraReady) {
    showResult('warning', 'Ative a camera primeiro.');
    return;
  }

  startAutoRecognition();
});

btnParar.addEventListener('click', () => {
  stopAutoRecognition();
});

loadModels()
  .then(() => {
    showResult('info', 'Modelos carregados. Toque em "Ativar camera" para continuar.');
    showPill('Modelos carregados');
    updateButtons();
  })
  .catch((error) => {
    btnCamera.disabled = true;
    btnTrocarCamera.disabled = true;
    btnIniciar.disabled = true;
    btnParar.disabled = true;
    showResult('warning', 'Nao foi possivel carregar os modelos: ' + error.message);
    showPill('Falha ao carregar modelos');
  });
</script>
</body>
</html>
