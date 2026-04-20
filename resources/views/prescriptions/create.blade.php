<x-app-layout title="New Prescription">
<div class="pt-4 max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('prescriptions.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">New Prescription</h2>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('prescriptions.store') }}" method="POST" class="space-y-5">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Appointment <span class="text-red-500">*</span></label>
                    <select name="appointment_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select appointment</option>
                        @foreach($appointments as $a)
                            <option value="{{ $a->id }}" {{ (old('appointment_id',request('appointment_id'))==$a->id)?'selected':'' }}>
                                {{ $a->patient->full_name }} — Dr. {{ $a->doctor->user->name }} — {{ $a->appointment_date->format('M d, Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prescription Date <span class="text-red-500">*</span></label>
                    <input type="date" name="prescribed_at" value="{{ old('prescribed_at',today()->format('Y-m-d')) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
            </div>

            {{-- Medicines --}}
            <div>
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-semibold text-gray-700">Medicines <span class="text-red-500">*</span></label>
                    <button type="button" onclick="addMedicine()" class="text-blue-600 text-sm hover:underline flex items-center gap-1"><i class="fas fa-plus-circle"></i> Add Medicine</button>
                </div>
                <div id="medicineRows" class="space-y-3">
                    <div class="medicine-row grid grid-cols-5 gap-2 p-3 bg-gray-50 rounded-lg">
                        <div>
                            <input type="text" name="items[0][medicine_name]" placeholder="Medicine name" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <input type="text" name="items[0][dosage]" placeholder="Dosage e.g. 500mg" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <input type="text" name="items[0][frequency]" placeholder="3x daily" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <input type="text" name="items[0][duration]" placeholder="7 days" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <button type="button" onclick="removeRow(this)" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('prescriptions.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">Save Prescription</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
let medIndex = 1;
function addMedicine() {
    const container = document.getElementById('medicineRows');
    const row = document.createElement('div');
    row.className = 'medicine-row grid grid-cols-5 gap-2 p-3 bg-gray-50 rounded-lg';
    row.innerHTML = `
        <input type="text" name="items[${medIndex}][medicine_name]" placeholder="Medicine name" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
        <input type="text" name="items[${medIndex}][dosage]" placeholder="Dosage" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
        <input type="text" name="items[${medIndex}][frequency]" placeholder="Frequency" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
        <input type="text" name="items[${medIndex}][duration]" placeholder="Duration" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
        <button type="button" onclick="removeRow(this)" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>`;
    container.appendChild(row);
    medIndex++;
}
function removeRow(btn) {
    const rows = document.querySelectorAll('.medicine-row');
    if (rows.length > 1) btn.closest('.medicine-row').remove();
}
</script>
@endpush
</x-app-layout>
