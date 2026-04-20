<x-app-layout title="Patient Profile">
<div class="pt-4">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('patients.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Patient Profile</h2>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('appointments.create') }}?patient_id={{ $patient->id }}" class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm flex items-center gap-1.5"><i class="fas fa-calendar-plus"></i> Book Appointment</a>
            <a href="{{ route('patients.files',$patient) }}" class="px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-sm flex items-center gap-1.5"><i class="fas fa-folder-open"></i> Files</a>
            @can('update',$patient)
            <a href="{{ route('patients.edit',$patient) }}" class="px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg text-sm flex items-center gap-1.5"><i class="fas fa-edit"></i> Edit</a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Info Card --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="h-16 w-16 rounded-full bg-teal-100 flex items-center justify-center text-teal-700 text-2xl font-bold">
                    {{ strtoupper(substr($patient->first_name,0,1)) }}
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">{{ $patient->full_name }}</h3>
                    <p class="text-gray-500 text-sm">{{ $patient->age }} years • {{ ucfirst($patient->gender) }}</p>
                </div>
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex items-start gap-2 text-gray-600"><i class="fas fa-phone text-gray-400 w-4 mt-0.5"></i>{{ $patient->phone }}</div>
                @if($patient->email)<div class="flex items-start gap-2 text-gray-600"><i class="fas fa-envelope text-gray-400 w-4 mt-0.5"></i>{{ $patient->email }}</div>@endif
                <div class="flex items-start gap-2 text-gray-600"><i class="fas fa-birthday-cake text-gray-400 w-4 mt-0.5"></i>{{ $patient->date_of_birth->format('M d, Y') }}</div>
                @if($patient->blood_group)<div class="flex items-start gap-2 text-gray-600"><i class="fas fa-tint text-gray-400 w-4 mt-0.5"></i>Blood: {{ $patient->blood_group }}</div>@endif
                @if($patient->address)<div class="flex items-start gap-2 text-gray-600"><i class="fas fa-map-marker-alt text-gray-400 w-4 mt-0.5"></i>{{ $patient->address }}</div>@endif
                @if($patient->emergency_contact)<div class="flex items-start gap-2 text-gray-600"><i class="fas fa-phone-alt text-red-400 w-4 mt-0.5"></i>Emergency: {{ $patient->emergency_contact }}</div>@endif
            </div>
            @if($patient->allergies)
            <div class="mt-4 bg-red-50 border border-red-200 rounded-lg p-3">
                <div class="text-xs font-semibold text-red-600 mb-1"><i class="fas fa-exclamation-triangle mr-1"></i>Allergies</div>
                <p class="text-sm text-red-700">{{ $patient->allergies }}</p>
            </div>
            @endif
            @if($patient->medical_history)
            <div class="mt-3 bg-blue-50 border border-blue-200 rounded-lg p-3">
                <div class="text-xs font-semibold text-blue-600 mb-1"><i class="fas fa-notes-medical mr-1"></i>Medical History</div>
                <p class="text-sm text-blue-700">{{ $patient->medical_history }}</p>
            </div>
            @endif
        </div>

        {{-- Right Side --}}
        <div class="lg:col-span-2 space-y-4">
            {{-- Appointments --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-gray-700">Treatment History</h3>
                    <a href="{{ route('appointments.index') }}?patient_id={{ $patient->id }}" class="text-blue-600 text-xs hover:underline">View all</a>
                </div>
                <div class="space-y-2">
                    @forelse($patient->appointments->take(5) as $appt)
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 text-sm">
                        <div>
                            <a href="{{ route('appointments.show',$appt) }}" class="font-medium text-gray-800 hover:text-blue-600">
                                {{ $appt->appointment_date->format('M d, Y') }} — Dr. {{ $appt->doctor->user->name }}
                            </a>
                            @if($appt->reason)<div class="text-gray-500 text-xs">{{ Str::limit($appt->reason,60) }}</div>@endif
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $appt->status==='completed'?'bg-green-100 text-green-700':($appt->status==='confirmed'?'bg-blue-100 text-blue-700':($appt->status==='cancelled'?'bg-red-100 text-red-700':'bg-yellow-100 text-yellow-700')) }}">
                            {{ ucfirst($appt->status) }}
                        </span>
                    </div>
                    @empty
                    <p class="text-gray-400 text-sm">No appointments yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Treatments --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Treatments Received</h3>
                @if($patient->treatments->isEmpty())
                    <p class="text-gray-400 text-sm">No treatments recorded.</p>
                @else
                <div class="flex flex-wrap gap-2">
                    @foreach($patient->treatments as $t)
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">{{ $t->name }}</span>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Prescriptions --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Prescriptions</h3>
                <div class="space-y-2">
                    @forelse($patient->prescriptions->take(5) as $rx)
                    <div class="flex items-center justify-between py-1.5 border-b border-gray-50 text-sm">
                        <div>
                            <span class="font-medium text-gray-800">{{ $rx->prescribed_at->format('M d, Y') }}</span>
                            <span class="text-gray-500 ml-2 text-xs">Dr. {{ $rx->doctor->user->name }}</span>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('prescriptions.show',$rx) }}" class="text-blue-600 hover:underline text-xs">View</a>
                            <a href="{{ route('prescriptions.download',$rx) }}" class="text-green-600 hover:underline text-xs"><i class="fas fa-download mr-0.5"></i>PDF</a>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-400 text-sm">No prescriptions yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Assigned Doctors --}}
            <div class="bg-white rounded-xl shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-700">Assigned Doctors</h3>
                    <button type="button" onclick="document.getElementById('assignDoctorForm').classList.toggle('hidden')"
                        class="text-blue-600 text-xs hover:underline flex items-center gap-1">
                        <i class="fas fa-plus-circle"></i> Assign Doctor
                    </button>
                </div>

                {{-- Inline assign form --}}
                <div id="assignDoctorForm" class="hidden mb-4 bg-blue-50 rounded-lg p-4 border border-blue-100">
                    <form action="{{ route('patients.assign-doctor', $patient) }}" method="POST" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Doctor <span class="text-red-500">*</span></label>
                                <select name="doctor_id" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                                    <option value="">Select doctor</option>
                                    @foreach($allDoctors as $d)
                                        @unless($patient->doctors->contains($d->id))
                                        <option value="{{ $d->id }}">{{ $d->user->name }} — {{ $d->specialization }}</option>
                                        @endunless
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Treatment Type</label>
                                <input type="text" name="treatment_type" placeholder="e.g. Orthodontics"
                                    class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                                <input type="checkbox" name="is_primary" value="1" class="rounded text-blue-600">
                                Set as primary doctor
                            </label>
                            <button type="submit" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium">
                                <i class="fas fa-check mr-1"></i>Assign
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Assigned doctors list --}}
                @if($patient->doctors->isEmpty())
                    <p class="text-gray-400 text-sm">No doctors assigned yet.</p>
                @else
                <div class="space-y-2">
                    @foreach($patient->doctors as $doc)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center gap-3">
                            @if($doc->profile_image)
                                <img src="{{ Storage::url($doc->profile_image) }}" class="h-9 w-9 rounded-full object-cover">
                            @else
                                <div class="h-9 w-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-semibold text-sm">
                                    {{ strtoupper(substr($doc->user->name,0,1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-800">{{ $doc->user->name }}</span>
                                    @if($doc->pivot->is_primary)
                                        <span class="px-1.5 py-0.5 bg-yellow-100 text-yellow-700 rounded text-xs font-semibold">Primary</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-xs text-gray-500">{{ $doc->specialization }}</span>
                                    @if($doc->pivot->treatment_type)
                                        <span class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full text-xs">{{ $doc->pivot->treatment_type }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('patients.remove-doctor', [$patient, $doc]) }}" method="POST"
                            onsubmit="return confirm('Remove this doctor from patient?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs flex items-center gap-1">
                                <i class="fas fa-times"></i> Remove
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
</x-app-layout>
