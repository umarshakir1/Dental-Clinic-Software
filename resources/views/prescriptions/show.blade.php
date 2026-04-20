<x-app-layout title="Prescription">
<div class="pt-4 max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('prescriptions.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Prescription #{{ $prescription->id }}</h2>
        <div class="ml-auto">
            <a href="{{ route('prescriptions.download',$prescription) }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        {{-- Header --}}
        <div class="flex justify-between items-start border-b pb-4 mb-5">
            <div>
                <h3 class="font-bold text-gray-800 text-lg">{{ \App\Models\Setting::get('clinic_name','Dental Clinic') }}</h3>
                <p class="text-gray-500 text-sm">{{ \App\Models\Setting::get('clinic_address') }}</p>
            </div>
            <div class="text-right text-sm text-gray-600">
                <p><span class="font-medium">Date:</span> {{ $prescription->prescribed_at->format('M d, Y') }}</p>
                <p><span class="font-medium">Ref #:</span> {{ str_pad($prescription->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

        {{-- Patient & Doctor --}}
        <div class="grid grid-cols-2 gap-4 mb-5">
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-xs font-semibold text-gray-500 uppercase mb-2">Patient</div>
                <div class="font-semibold text-gray-800">{{ $prescription->patient->full_name }}</div>
                <div class="text-sm text-gray-600">{{ $prescription->patient->age }} years • {{ ucfirst($prescription->patient->gender) }}</div>
                <div class="text-sm text-gray-600">{{ $prescription->patient->phone }}</div>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <div class="text-xs font-semibold text-gray-500 uppercase mb-2">Doctor</div>
                <div class="font-semibold text-gray-800">Dr. {{ $prescription->doctor->user->name }}</div>
                <div class="text-sm text-gray-600">{{ $prescription->doctor->specialization }}</div>
                <div class="text-sm text-gray-600">{{ $prescription->doctor->user->email }}</div>
            </div>
        </div>

        {{-- Notes --}}
        @if($prescription->notes)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-5">
            <p class="text-sm text-blue-700">{{ $prescription->notes }}</p>
        </div>
        @endif

        {{-- Medicines Table --}}
        <h4 class="font-semibold text-gray-700 mb-3">Prescribed Medicines</h4>
        <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-2 font-semibold text-gray-600 border-b">#</th>
                    <th class="text-left px-4 py-2 font-semibold text-gray-600 border-b">Medicine</th>
                    <th class="text-left px-4 py-2 font-semibold text-gray-600 border-b">Dosage</th>
                    <th class="text-left px-4 py-2 font-semibold text-gray-600 border-b">Frequency</th>
                    <th class="text-left px-4 py-2 font-semibold text-gray-600 border-b">Duration</th>
                    <th class="text-left px-4 py-2 font-semibold text-gray-600 border-b">Instructions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($prescription->items as $i => $item)
                <tr>
                    <td class="px-4 py-2 text-gray-500">{{ $i+1 }}</td>
                    <td class="px-4 py-2 font-medium text-gray-800">{{ $item->medicine_name }}</td>
                    <td class="px-4 py-2 text-gray-700">{{ $item->dosage }}</td>
                    <td class="px-4 py-2 text-gray-700">{{ $item->frequency }}</td>
                    <td class="px-4 py-2 text-gray-700">{{ $item->duration }}</td>
                    <td class="px-4 py-2 text-gray-500 text-xs">{{ $item->instructions ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 pt-4 border-t text-right">
            <p class="text-sm text-gray-500">Dr. {{ $prescription->doctor->user->name }}</p>
            <p class="text-xs text-gray-400">{{ $prescription->doctor->specialization }}</p>
        </div>
    </div>
</div>
</x-app-layout>
