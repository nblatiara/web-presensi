@extends('layouts.app')

@section('content')

<h3>Registrasi Wajah: {{ $mahasiswa->nama }}</h3>

<div class="camera-wrapper">
    <video id="video" autoplay playsinline></video>
</div>

<canvas id="canvas" style="display:none;"></canvas>

<form id="form-wajah" method="POST" action="{{ route('mahasiswa.wajah.simpan') }}">
    @csrf
    <input type="hidden" name="image" id="image">
    <input type="hidden" name="descriptor" id="descriptor">
    <button type="button" onclick="capture()" class="btn-capture">
            Simpan Wajah
        </button>
    </form>

@endsection

@push('scripts')
<script src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script>

<script>
const video = document.getElementById('video');

async function startCamera() {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: true });
        video.srcObject = stream;
        console.log('Camera started');
    } catch (err) {
        console.error(err);
        alert('Kamera tidak bisa diakses. Periksa izin browser.');
    }
}

async function loadModels() {
    await faceapi.nets.tinyFaceDetector.loadFromUri('/models');
    await faceapi.nets.faceLandmark68Net.loadFromUri('/models');
    await faceapi.nets.faceRecognitionNet.loadFromUri('/models');
    console.log('Model loaded');
}

async function capture() {
    const canvas = document.getElementById('canvas');
    const imageInput = document.getElementById('image');
    const descriptorInput = document.getElementById('descriptor');

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);

    imageInput.value = canvas.toDataURL('image/png');

    const detection = await faceapi
        .detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
        .withFaceLandmarks()
        .withFaceDescriptor();

    if (!detection) {
        alert('Wajah tidak terdeteksi. Hadapkan wajah ke kamera.');
        return;
    }

    descriptorInput.value = JSON.stringify(
        Array.from(detection.descriptor)
    );

    document.getElementById('form-wajah').submit();
}

window.addEventListener('DOMContentLoaded', async () => {
    await loadModels();
    await startCamera();
});
</script>
@endpush