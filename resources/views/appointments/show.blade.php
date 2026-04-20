<x-app-layout title="Appointment Details">
<div class="pt-4 max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('appointments.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Appointment Details</h2>
        <div class="ml-auto flex gap-2">
            @if(!$appointment->isCancelled() && !$appointment->isCompleted())
                <a href="{{ route('appointments.edit',$appointment) }}" class="px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg text-sm flex items-center gap-1.5"><i class="fas fa-edit"></i> Edit</a>
                <form action="{{ route('appointments.cancel',$appointment) }}" method="POST" onsubmit="return confirm('Cancel this appointment?')">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm flex items-center gap-1.5"><i class="fas fa-times-circle"></i> Cancel</button>
                </form>
            @endif
            @if($appointment->isConfirmed() && !$appointment->prescription)
                <a href="{{ route('prescriptions.create') }}?appointment_id={{ $appointment->id }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm flex items-center gap-1.5"><i class="fas fa-prescription"></i> Prescribe</a>
            @endif
            @if($appointment->isCompleted() && !$appointment->invoice)
                <a href="{{ route('invoices.create') }}?appointment_id={{ $appointment->id }}" class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm flex items-center gap-1.5"><i class="fas fa-file-invoice-dollar"></i> Create Invoice</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">
            <h3 class="font-semibold text-gray-700 border-b pb-2">Appointment Info</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Status</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $appointment->status==='completed'?'bg-green-100 text-green-700':($appointment->status==='confirmed'?'bg-blue-100 text-blue-700':($appointment->status==='cancelled'?'bg-red-100 text-red-700':'bg-yellow-100 text-yellow-700')) }}">{{ ucfirst($appointment->status) }}</span>
                </div>
                <div class="flex justify-between"><span class="text-gray-500">Date</span><span class="font-medium text-gray-800">{{ $appointment->appointment_date->format('D, M d, Y') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Time</span><span class="font-medium text-gray-800">{{ substr($appointment->appointment_time,0,5) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Duration</span><span class="font-medium text-gray-800">{{ $appointment->duration_minutes }} minutes</span></div>
                @if($appointment->reason)
                <div><span class="text-gray-500">Reason</span><p class="mt-1 text-gray-800">{{ $appointment->reason }}</p></div>
                @endif
                @if($appointment->notes)
                <div><span class="text-gray-500">Notes</span><p class="mt-1 text-gray-800">{{ $appointment->notes }}</p></div>
                @endif
                @if($appointment->isCancelled())
                <div><span class="text-gray-500">Cancelled at</span><p class="mt-1 text-gray-800">{{ $appointment->cancelled_at?->format('M d, Y H:i') }}</p></div>
                @endif
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h3 class="font-semibold text-gray-700 border-b pb-2 mb-3">Patient</h3>
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-teal-100 flex items-center justify-center text-teal-700 font-semibold">{{ strtoupper(substr($appointment->patient->first_name,0,1)) }}</div>
                    <div>
                        <a href="{{ route('patients.show',$appointment->patient) }}" class="font-medium text-blue-600 hover:underline">{{ $appointment->patient->full_name }}</a>
                        <div class="text-gray-500 text-xs">{{ $appointment->patient->phone }} &bull; {{ $appointment->patient->age }} yrs</div>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h3 class="font-semibold text-gray-700 border-b pb-2 mb-3">Doctor</h3>
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-semibold">{{ strtoupper(substr($appointment->doctor->user->name,0,1)) }}</div>
                    <div>
                        <a href="{{ route('doctors.show',$appointment->doctor) }}" class="font-medium text-blue-600 hover:underline">{{ $appointment->doctor->user->name }}</a>
                        <div class="text-gray-500 text-xs">{{ $appointment->doctor->specialization }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Prescription --}}
    @if($appointment->prescription)
    <div class="mt-4 bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-gray-700">Prescription</h3>
            <div class="flex gap-2">
                <a href="{{ route('prescriptions.show',$appointment->prescription) }}" class="text-blue-600 hover:underline text-sm">View</a>
                <a href="{{ route('prescriptions.download',$appointment->prescription) }}" class="text-green-600 hover:underline text-sm"><i class="fas fa-download mr-1"></i>PDF</a>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
            @foreach($appointment->prescription->items as $item)
            <div class="border border-gray-200 rounded-lg p-2 text-xs">
                <div class="font-semibold text-gray-800">{{ $item->medicine_name }}</div>
                <div class="text-gray-500">{{ $item->dosage }} — {{ $item->frequency }}</div>
                <div class="text-blue-500">{{ $item->duration }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Invoice --}}
    @if($appointment->invoice)
    <div class="mt-4 bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-gray-700">Invoice — {{ $appointment->invoice->invoice_number }}</h3>
            <div class="flex items-center gap-3">
                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $appointment->invoice->isPaid()?'bg-green-100 text-green-700':'bg-yellow-100 text-yellow-700' }}">{{ ucfirst($appointment->invoice->status) }}</span>
                <a href="{{ route('invoices.show',$appointment->invoice) }}" class="text-blue-600 hover:underline text-sm">View Invoice</a>
            </div>
        </div>
        <div class="text-sm text-gray-700">Total: <span class="font-bold">${{ number_format($appointment->invoice->total,2) }}</span></div>
    </div>
    @endif
</div>
</x-app-layout>
