<x-app-layout title="Sign Consent Form">
<div class="pt-4 max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('consent-forms.show', $patientConsentForm->consent_form_id) }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Consent Form — {{ $patientConsentForm->consentForm->title }}</h2>
    </div>

    {{-- Patient Info --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl px-5 py-3 mb-5 flex items-center gap-3 text-sm">
        <i class="fas fa-user-circle text-blue-500 text-lg"></i>
        <div>
            <span class="font-semibold text-blue-800">{{ $patientConsentForm->patient->full_name }}</span>
            <span class="text-blue-500 ml-2">{{ $patientConsentForm->patient->phone }}</span>
        </div>
        <span class="ml-auto px-2 py-0.5 rounded-full text-xs font-medium
            {{ $patientConsentForm->status === 'signed' ? 'bg-green-100 text-green-700' : ($patientConsentForm->status === 'declined' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
            {{ ucfirst($patientConsentForm->status) }}
        </span>
    </div>

    {{-- Form Body --}}
    <div class="bg-white rounded-xl shadow-sm p-6 mb-5">
        <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap border border-gray-100 rounded-lg p-4 bg-gray-50">{{ $patientConsentForm->consentForm->body }}</div>
    </div>

    @if($patientConsentForm->isSigned())
    {{-- Show existing signature --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-3"><i class="fas fa-signature mr-1 text-green-600"></i> Signature Captured</h3>
        <div class="border border-gray-200 rounded-lg bg-gray-50 p-2 inline-block">
            <img src="{{ $patientConsentForm->signature_data }}" alt="Signature" class="max-h-32">
        </div>
        <p class="text-xs text-gray-500 mt-2">Signed on {{ $patientConsentForm->signed_at->format('M d, Y \a\t H:i') }}</p>
    </div>
    @else
    {{-- Signature pad --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-1"><i class="fas fa-pen-nib mr-1 text-blue-600"></i> Patient Signature</h3>
        <p class="text-xs text-gray-500 mb-4">Ask the patient to sign in the box below using a mouse or touch screen.</p>

        <canvas id="signaturePad" width="700" height="200"
            class="border-2 border-dashed border-gray-300 rounded-lg w-full bg-white cursor-crosshair touch-none"></canvas>

        <div class="flex gap-3 mt-3">
            <button type="button" onclick="clearPad()" class="px-3 py-1.5 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50">
                <i class="fas fa-eraser mr-1"></i> Clear
            </button>
            <span id="sigError" class="text-red-500 text-sm hidden"><i class="fas fa-exclamation-circle mr-1"></i> Please provide a signature.</span>
        </div>

        <form id="signForm" action="{{ route('patient-consent.sign.submit', $patientConsentForm) }}" method="POST" class="mt-5">
            @csrf
            <input type="hidden" name="signature_data" id="signatureData">
            <div class="flex gap-3 justify-end">
                <a href="{{ route('consent-forms.show', $patientConsentForm->consent_form_id) }}"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
                <button type="button" onclick="submitSignature()"
                    class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> Confirm & Sign
                </button>
            </div>
        </form>
    </div>
    @endif
</div>

@push('scripts')
<script>
const canvas  = document.getElementById('signaturePad');
const ctx     = canvas.getContext('2d');
let drawing   = false;
let hasDrawn  = false;

function getPos(e) {
    const r = canvas.getBoundingClientRect();
    const scaleX = canvas.width / r.width;
    const scaleY = canvas.height / r.height;
    if (e.touches) {
        return { x: (e.touches[0].clientX - r.left) * scaleX, y: (e.touches[0].clientY - r.top) * scaleY };
    }
    return { x: (e.clientX - r.left) * scaleX, y: (e.clientY - r.top) * scaleY };
}

function startDraw(e) { e.preventDefault(); drawing = true; const p = getPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); }
function draw(e)       { e.preventDefault(); if (!drawing) return; hasDrawn = true; const p = getPos(e); ctx.lineWidth = 2; ctx.lineCap = 'round'; ctx.strokeStyle = '#1e3a5f'; ctx.lineTo(p.x, p.y); ctx.stroke(); }
function stopDraw(e)   { drawing = false; }

canvas.addEventListener('mousedown',  startDraw);
canvas.addEventListener('mousemove',  draw);
canvas.addEventListener('mouseup',    stopDraw);
canvas.addEventListener('mouseleave', stopDraw);
canvas.addEventListener('touchstart', startDraw, { passive: false });
canvas.addEventListener('touchmove',  draw,      { passive: false });
canvas.addEventListener('touchend',   stopDraw);

function clearPad() { ctx.clearRect(0, 0, canvas.width, canvas.height); hasDrawn = false; }

function submitSignature() {
    if (!hasDrawn) { document.getElementById('sigError').classList.remove('hidden'); return; }
    document.getElementById('sigError').classList.add('hidden');
    document.getElementById('signatureData').value = canvas.toDataURL('image/png');
    document.getElementById('signForm').submit();
}
</script>
@endpush
</x-app-layout>
