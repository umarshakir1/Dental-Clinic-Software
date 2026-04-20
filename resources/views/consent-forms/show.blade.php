<x-app-layout title="Consent Form">
<div class="pt-4">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('consent-forms.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">{{ $consentForm->title }}</h2>
        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $consentForm->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
            {{ $consentForm->is_active ? 'Active' : 'Inactive' }}
        </span>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('consent-forms.edit', $consentForm) }}" class="px-3 py-1.5 border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50 flex items-center gap-1.5">
                <i class="fas fa-edit text-xs"></i> Edit
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Form Content --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-xl shadow-sm p-6">
                @if($consentForm->description)
                <p class="text-sm text-gray-500 mb-4 italic">{{ $consentForm->description }}</p>
                @endif
                <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap text-sm leading-relaxed border border-gray-100 rounded-lg p-4 bg-gray-50">{{ $consentForm->body }}</div>
            </div>

            {{-- Assigned Patients --}}
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Assigned Patients</h3>
                    <span class="text-xs text-gray-500">{{ $consentForm->patientConsentForms->count() }} total</span>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-5 py-2 font-semibold text-gray-600 text-xs">Patient</th>
                            <th class="text-center px-5 py-2 font-semibold text-gray-600 text-xs">Status</th>
                            <th class="text-left px-5 py-2 font-semibold text-gray-600 text-xs">Signed At</th>
                            <th class="text-left px-5 py-2 font-semibold text-gray-600 text-xs">Assigned By</th>
                            <th class="px-5 py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($consentForm->patientConsentForms as $pcf)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <a href="{{ route('patients.show', $pcf->patient) }}" class="font-medium text-blue-600 hover:underline">
                                    {{ $pcf->patient->full_name }}
                                </a>
                            </td>
                            <td class="px-5 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ $pcf->status === 'signed' ? 'bg-green-100 text-green-700' : ($pcf->status === 'declined' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ ucfirst($pcf->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-gray-500 text-xs">{{ $pcf->signed_at ? $pcf->signed_at->format('M d, Y H:i') : '—' }}</td>
                            <td class="px-5 py-3 text-gray-500 text-xs">{{ $pcf->assignedBy?->name ?? '—' }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2 justify-end">
                                    @if($pcf->isPending())
                                    <a href="{{ route('patient-consent.sign', $pcf) }}" class="text-xs text-blue-600 hover:underline">Sign</a>
                                    <form action="{{ route('patient-consent.decline', $pcf) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-xs text-red-600 hover:underline">Decline</button>
                                    </form>
                                    @endif
                                    @if($pcf->isSigned())
                                    <a href="{{ route('patient-consent.sign', $pcf) }}" class="text-xs text-gray-500 hover:underline">View</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-5 py-6 text-center text-gray-400 text-sm">No patients assigned yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Assign Panel --}}
        <div class="space-y-5">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h3 class="font-semibold text-gray-800 mb-4"><i class="fas fa-user-plus mr-1 text-blue-500"></i> Assign to Patient</h3>
                <form action="{{ route('consent-forms.assign', $consentForm) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Select Patient</label>
                        <select name="patient_id" required class="w-full border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                            <option value="">Choose patient...</option>
                            @foreach($patients as $p)
                                <option value="{{ $p->id }}">{{ $p->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Assign Form</button>
                </form>
            </div>

            {{-- Stats --}}
            <div class="bg-white rounded-xl shadow-sm p-5 space-y-3">
                <h3 class="font-semibold text-gray-800 mb-2">Summary</h3>
                @php
                    $signed   = $consentForm->patientConsentForms->where('status','signed')->count();
                    $pending  = $consentForm->patientConsentForms->where('status','pending')->count();
                    $declined = $consentForm->patientConsentForms->where('status','declined')->count();
                @endphp
                <div class="flex justify-between text-sm"><span class="text-gray-500">Total Assigned</span><span class="font-semibold">{{ $consentForm->patientConsentForms->count() }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-green-600">Signed</span><span class="font-semibold text-green-700">{{ $signed }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-yellow-600">Pending</span><span class="font-semibold text-yellow-700">{{ $pending }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-red-500">Declined</span><span class="font-semibold text-red-600">{{ $declined }}</span></div>
                <div class="text-xs text-gray-400 pt-2 border-t">Created: {{ $consentForm->created_at->format('M d, Y') }}</div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
