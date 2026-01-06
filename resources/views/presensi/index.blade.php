@extends('layouts.app')

@section('content')

<h3>Presensi Wajah</h3>

<div class="camera-wrapper">
    <video id="video" autoplay playsinline></video>
</div>

<canvas id="canvas" style="display:none;"></canvas>

<form id="form-presensi" method="POST" action="{{ route('presensi.store') }}">
    @csrf
    <input type="hidden" name="foto_presensi" id="foto_presensi">
    <input type="hidden" name="status" id="status">
    <input type="hidden" name="scan_descriptor" id="scan_descriptor">
</form>



@endsection

@push('scripts')
<script src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script>

<script>
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');

const registeredDescriptor = new Float32Array(
    JSON.parse(@json($faceDescriptor))
);

let streamAktif = null;
let isProcessing = false;   // ⬅️ kunci proses
let intervalScan = null;

async function startCamera() {
    streamAktif = await navigator.mediaDevices.getUserMedia({ video: true });
    video.srcObject = streamAktif;
}

function stopCamera() {
    if (streamAktif) {
        streamAktif.getTracks().forEach(track => track.stop());
        streamAktif = null;
    }
}

async function loadModels() {
    await faceapi.nets.tinyFaceDetector.loadFromUri('/models');
    await faceapi.nets.faceLandmark68Net.loadFromUri('/models');
    await faceapi.nets.faceRecognitionNet.loadFromUri('/models');
}

async function autoPresensi() {
    if (isProcessing) return; // cegah double scan

    isProcessing = true;

    const detection = await faceapi
        .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
        .withFaceLandmarks()
        .withFaceDescriptor();

    if (!detection) {
        isProcessing = false;
        return;
    }

    const distance = faceapi.euclideanDistance(
        detection.descriptor,
        registeredDescriptor
    );

    if (distance > 0.5) {
        stopCamera(); // ⬅️ hentikan stream dulu
        alert('Wajah tidak sesuai dengan akun');

        // nyalakan ulang kamera
        await startCamera();

        isProcessing = false;
        return;
    }

    document.getElementById('scan_descriptor').value =
    JSON.stringify(Array.from(detection.descriptor));

    // BERHASIL -> stop semua
    clearInterval(intervalScan);

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);

    document.getElementById('foto_presensi').value =
        canvas.toDataURL('image/png');

    document.getElementById('status').value = 'hadir';

    stopCamera();

    document.getElementById('form-presensi').submit();
}

window.addEventListener('DOMContentLoaded', async () => {
    await loadModels();
    await startCamera();

    // scan 1x setiap 1.5 detik
    intervalScan = setInterval(autoPresensi, 1500);
});
</script>
@endpush