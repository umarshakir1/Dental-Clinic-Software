<x-app-layout title="Book Appointment">
<div class="pt-4 max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('appointments.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Book New Appointment</h2>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('appointments.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
                    <select name="patient_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        <option value="">Select patient</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}" {{ (old('patient_id',request('patient_id'))==$p->id)?'selected':'' }}>{{ $p->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Doctor <span class="text-red-500">*</span></label>
                    <select name="doctor_id" id="doctorSelect" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        <option value="">Select doctor</option>
                        @foreach($doctors as $d)
                            <option value="{{ $d->id }}" {{ old('doctor_id')==$d->id?'selected':'' }}>{{ $d->user->name }} — {{ $d->specialization }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date <span class="text-red-500">*</span></label>
                    <input type="date" name="appointment_date" id="dateInput" value="{{ old('appointment_date') }}" min="{{ today()->format('Y-m-d') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Time Slot <span class="text-red-500">*</span></label>
                    <select name="appointment_time" id="timeSlot" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        <option value="">Select date & doctor first</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Duration (minutes)</label>
                    <select name="duration_minutes" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @foreach([15,20,30,45,60,90] as $d)
                            <option value="{{ $d }}" {{ old('duration_minutes',30)==$d?'selected':'' }}>{{ $d }} min</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Reason / Chief Complaint</label>
                <textarea name="reason" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('reason') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes') }}</textarea>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('appointments.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">Book Appointment</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
function loadSlots() {
    const doctor = document.getElementById('doctorSelect').value;
    const date   = document.getElementById('dateInput').value;
    const select = document.getElementById('timeSlot');
    if (!doctor || !date) return;
    select.innerHTML = '<option>Loading...</option>';
    fetch(`{{ route('appointments.slots') }}?doctor_id=${doctor}&date=${date}`)
        .then(r => r.json())
        .then(slots => {
            select.innerHTML = '<option value="">Select a slot</option>';
            if (!slots.length) { select.innerHTML = '<option>No slots available</option>'; return; }
            slots.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.time;
                opt.text  = s.time + (s.available ? '' : ' (Booked)');
                opt.disabled = !s.available;
                select.appendChild(opt);
            });
        });
}
document.getElementById('doctorSelect').addEventListener('change', loadSlots);
document.getElementById('dateInput').addEventListener('change', loadSlots);
</script>
@endpush
</x-app-layout>
