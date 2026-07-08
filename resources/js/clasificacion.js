import axios from 'axios';
import Swal from 'sweetalert2';

const CameraManager = {
    video: null,
    canvas: null,
    stream: null,

    elements: {
        startBtn: () => document.getElementById('btn-start-camera'),
        stopBtn: () => document.getElementById('btn-stop-camera'),
        captureBtn: () => document.getElementById('btn-capture'),
        retryBtn: () => document.getElementById('btn-retry'),
        submitBtn: () => document.getElementById('btn-submit'),
        video: () => document.getElementById('video'),
        canvas: () => document.getElementById('canvas'),
        preview: () => document.getElementById('preview'),
        cameraContainer: () => document.getElementById('camera-container'),
        cameraPlaceholder: () => document.getElementById('camera-placeholder'),
        cameraError: () => document.getElementById('camera-error'),
        loadingOverlay: () => document.getElementById('loading-overlay'),
        resultSection: () => document.getElementById('result-section'),
        confirmSection: () => document.getElementById('confirm-section'),
        scanOverlay: () => document.getElementById('scan-overlay'),
        residuoNombre: () => document.getElementById('residuo-nombre'),
        confianzaBar: () => document.getElementById('confianza-bar'),
        confianzaText: () => document.getElementById('confianza-text'),
        canecaCircle: () => document.getElementById('caneca-color-circle'),
        canecaNombre: () => document.getElementById('caneca-nombre'),
        canecaDescripcion: () => document.getElementById('caneca-descripcion'),
        feedback: () => document.getElementById('clasificacion-feedback'),
        sugerenciaBox: () => document.getElementById('clasificacion-sugerencia-box'),
        sugerenciaText: () => document.getElementById('clasificacion-sugerencia-text'),
        inputResiduo: () => document.getElementById('input-residuo'),
        inputContenedor: () => document.getElementById('input-contenedor'),
        inputImagen: () => document.getElementById('input-imagen'),
        formRegistro: () => document.getElementById('form-registro'),
    },

    canecaColors: {
        blanco: { bg: '#ffffff', border: '#343a40', label: 'BLANCA', text: '#343a40', desc: 'Residuos aprovechables limpios y secos' },
        verde: { bg: '#28a745', border: '#1e7e34', label: 'VERDE', text: '#fff', desc: 'Residuos orgánicos aprovechables' },
        negro: { bg: '#343a40', border: '#23272b', label: 'NEGRA', text: '#fff', desc: 'Residuos no aprovechables' },
        rojo: { bg: '#dc3545', border: '#bd2130', label: 'ROJO', text: '#fff', desc: 'Residuos peligrosos y electrónicos' },
    },

    init() {
        this.bindEvents();
    },

    bindEvents() {
        const el = this.elements;
        el.startBtn()?.addEventListener('click', () => this.startCamera());
        el.stopBtn()?.addEventListener('click', () => this.stopCamera());
        el.captureBtn()?.addEventListener('click', () => this.capture());
        el.retryBtn()?.addEventListener('click', () => this.reset());
        el.formRegistro()?.addEventListener('submit', (e) => this.submitRegistro(e));
    },

    async startCamera() {
        const el = this.elements;
        el.cameraError()?.classList.add('d-none');
        try {
            this.stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'environment', width: { ideal: 1280 }, height: { ideal: 720 } }
            });
            el.video().srcObject = this.stream;
            el.cameraPlaceholder().style.display = 'none';
            el.cameraContainer().style.display = 'block';
        } catch (err) {
            let msg = 'No se pudo acceder a la cámara.';
            if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') msg = 'Permiso de cámara denegado.';
            else if (err.name === 'NotFoundError') msg = 'No se encontró ninguna cámara.';
            el.cameraError().textContent = msg;
            el.cameraError().classList.remove('d-none');
        }
    },

    stopCamera() {
        if (this.stream) {
            this.stream.getTracks().forEach(track => track.stop());
            this.stream = null;
        }
        const el = this.elements;
        el.video().srcObject = null;
        el.cameraContainer().style.display = 'none';
        el.cameraPlaceholder().style.display = 'block';
    },

    capture() {
        const el = this.elements;
        const video = el.video();
        const canvas = document.createElement('canvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0);
        const imageData = canvas.toDataURL('image/jpeg', 0.85);
        el.preview().src = imageData;
        el.inputImagen().value = imageData;
        this.stopCamera();
        this.classify(imageData);
    },

    async classify(imageData) {
        const el = this.elements;
        el.loadingOverlay().style.display = 'block';
        try {
            const response = await axios.post('/clasificacion/clasificar-imagen', { imagen: imageData });
            el.loadingOverlay().style.display = 'none';
            if (!response.data.success) {
                Swal.fire({ icon: 'error', title: 'Error', text: response.data.message || 'No se pudo clasificar' });
                return;
            }
            this.showResult(response.data);
        } catch (err) {
            el.loadingOverlay().style.display = 'none';
            console.error('Error en clasificación:', err);
            Swal.fire({ icon: 'error', title: 'Error', text: err.response?.data?.message || err.message });
        }
    },

    showResult(data) {
        const el = this.elements;
        const { residuo, contenedor, confianza, es_especial, mensaje_especial } = data;
        const confianzaPct = Math.round(confianza * 100);

        const residuoNombre = el.residuoNombre();
        const confianzaBar = el.confianzaBar();
        const confianzaText = el.confianzaText();
        const canecaCircle = el.canecaCircle();
        const canecaNombre = el.canecaNombre();
        const canecaDescripcion = el.canecaDescripcion();
        const resultSection = el.resultSection();
        const confirmSection = el.confirmSection();
        const inputResiduo = el.inputResiduo();
        const inputContenedor = el.inputContenedor();

        if (!residuoNombre || !confianzaBar || !confianzaText || !canecaCircle || !canecaNombre || !canecaDescripcion || !resultSection || !confirmSection || !inputResiduo || !inputContenedor) {
            console.error('Faltan elementos esenciales del DOM');
            return;
        }

        residuoNombre.textContent = residuo.nombre;
        confianzaBar.style.width = confianzaPct + '%';
        confianzaBar.setAttribute('aria-valuenow', confianzaPct);
        confianzaText.textContent = confianzaPct;

        if (es_especial) {
            canecaCircle.style.background = '#dc3545';
            canecaCircle.style.borderColor = '#bd2130';
            canecaNombre.textContent = 'PUNTO ESPECIAL';
            canecaNombre.style.color = '#dc3545';
            canecaDescripcion.textContent = mensaje_especial || 'Debe llevarse a un punto de recolección autorizado.';
            inputContenedor.value = '';
            inputResiduo.value = residuo.clase_yolo;
            resultSection.style.display = 'block';
            confirmSection.style.display = 'none';
        } else {
            const colorInfo = this.canecaColors[contenedor.color] || this.canecaColors.blanco;
            canecaCircle.style.background = colorInfo.bg;
            canecaCircle.style.borderColor = colorInfo.border;
            canecaNombre.textContent = colorInfo.label;
            canecaNombre.style.color = colorInfo.text;
            canecaDescripcion.textContent = contenedor.descripcion;
            inputResiduo.value = residuo.clase_yolo;
            inputContenedor.value = contenedor.id;
            resultSection.style.display = 'block';
            confirmSection.style.display = 'block';
        }

        // Feedback (opcional, puede ser bloqueado)
        const feedback = el.feedback();
        if (feedback) {
            feedback.classList.remove('d-none', 'alert-success', 'alert-danger');
            if (confianza >= 0.6) {
                feedback.className = 'alert alert-success mt-3';
                feedback.innerHTML = '<i class="fas fa-check-circle me-2"></i>Residuo identificado correctamente.';
            } else {
                feedback.className = 'alert alert-warning mt-3';
                feedback.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Confianza baja.';
            }
        }

        // Sugerencia (opcional, puede ser bloqueada)
        const sugBox = el.sugerenciaBox();
        const sugText = el.sugerenciaText();
        if (sugBox && sugText) {
            if (data.sugerencia) {
                sugText.textContent = data.sugerencia;
                sugBox.classList.remove('d-none');
            } else {
                sugBox.classList.add('d-none');
                sugText.textContent = '';
            }
        }

        inputResiduo.value = residuo.clase_yolo;
        inputContenedor.value = contenedor.id;
        resultSection.style.display = 'block';
        confirmSection.style.display = 'block';

        const cameraSection = document.getElementById('camera-section');
        if (cameraSection) cameraSection.scrollIntoView({ behavior: 'smooth' });
    },

    async submitRegistro(e) {
        e.preventDefault();
        const el = this.elements;
        const form = el.formRegistro();
        const formData = new FormData(form);
        el.submitBtn().disabled = true;
        el.submitBtn().innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Registrando...';
        try {
            const response = await axios.post('/clasificacion/procesar', Object.fromEntries(formData));
            if (response.data.success) {
                const data = response.data;
                let html = data.puntos_obtenidos > 0
                    ? `<p class="mb-2 text-success fw-bold">¡Ciclo completado! +${data.puntos_obtenidos} punto</p><p class="mb-0">Total: <strong>${data.puntos_totales} puntos</strong></p>`
                    : `<p class="mb-2">Depósito registrado.</p><div class="progress mb-2" style="height:20px"><div class="progress-bar bg-success" style="width:${(data.depositos_acumulados/5)*100}%"></div></div><p><strong>${data.depositos_acumulados}/5</strong> – te faltan <strong>${data.depositos_necesarios}</strong> para ganar 1 punto</p>`;
                await Swal.fire({ icon: data.puntos_obtenidos > 0 ? 'success' : 'info', title: data.puntos_obtenidos > 0 ? '¡Ciclo completado!' : 'Depósito registrado', html, confirmButtonColor: '#28a745' });
                this.reset();
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: response.data.message || 'No se pudo registrar' });
            }
        } catch (err) {
            Swal.fire({ icon: 'error', title: 'Error', text: err.response?.data?.message || 'Error al registrar' });
        } finally {
            el.submitBtn().disabled = false;
            el.submitBtn().innerHTML = '<i class="fas fa-check me-2"></i>Registrar reciclaje';
        }
    },

    reset() {
        const el = this.elements;
        el.resultSection().style.display = 'none';
        el.confirmSection().style.display = 'none';
        const fb = el.feedback();
        if (fb) fb.classList.add('d-none');
        const sb = el.sugerenciaBox();
        const st = el.sugerenciaText();
        if (sb) sb.classList.add('d-none');
        if (st) st.textContent = '';
        el.preview().src = '';
        el.inputImagen().value = '';
        el.inputResiduo().value = '';
        el.inputContenedor().value = '';
        el.formRegistro()?.reset();
        el.cameraPlaceholder().style.display = 'block';
    }
};

// Inicialización robusta (typo corregido)
function iniciarClasificador() {
    if (document.getElementById('btn-start-camera')) {
        CameraManager.init();
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', iniciarClasificador);
} else {
    iniciarClasificador();
}