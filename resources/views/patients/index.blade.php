<x-app-layout title="Patients">
<div class="pt-4" x-data="patientFilters()" x-init="init()">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Patients</h2>
            <p class="text-sm text-gray-500">{{ $patients->total() }} patient(s) found</p>
        </div>
        <div class="flex gap-2">
            <button @click="showFilters = !showFilters"
                class="px-3 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50 flex items-center gap-1.5"
                :class="showFilters ? 'bg-blue-50 border-blue-300 text-blue-700' : ''">
                <i class="fas fa-filter text-xs"></i> Filters
                @if(count($activeFilters))
                    <span class="bg-blue-600 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs">{{ count($activeFilters) }}</span>
                @endif
            </button>
            @can('create',\App\Models\Patient::class)
            <a href="{{ route('patients.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="fas fa-plus"></i> Register Patient
            </a>
            @endcan
        </div>
    </div>

    {{-- Always-visible Doctor Quick Filter (hidden for doctor role) --}}
    @unless($isDoctor)
    <div class="bg-white rounded-xl shadow-sm px-5 py-3 mb-4 flex items-center gap-3">
        <span class="text-sm font-medium text-gray-600 whitespace-nowrap"><i class="fas fa-user-md mr-1 text-blue-500"></i> Filter by Doctor:</span>
        <form method="GET" action="{{ route('patients.index') }}" class="flex items-center gap-2 flex-1">
            @foreach(request()->except(['doctor_id','page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach
            <select name="doctor_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 min-w-[200px]">
                <option value="">All Doctors</option>
                @foreach($doctors as $d)
                    <option value="{{ $d->id }}" {{ request('doctor_id')==$d->id ? 'selected' : '' }}>{{ $d->user->name }} — {{ $d->specialization }}</option>
                @endforeach
            </select>
            @if($selectedDoctor)
            <a href="{{ route('patients.index', request()->except('doctor_id')) }}"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium hover:bg-blue-200">
                Dr. {{ $selectedDoctor->user->name }}
                <i class="fas fa-times text-xs"></i>
            </a>
            @endif
        </form>
    </div>
    @else
    <div class="bg-blue-50 border border-blue-200 rounded-xl px-5 py-3 mb-4 flex items-center gap-2 text-sm text-blue-700">
        <i class="fas fa-user-md"></i>
        Showing only your assigned patients.
    </div>
    @endunless

    {{-- Filter Panel --}}
    <div x-show="showFilters" x-transition class="bg-white rounded-xl shadow-sm p-5 mb-4 border border-gray-100">
        <form method="GET" action="{{ route('patients.index') }}" id="filterForm" class="space-y-4">
            {{-- Search --}}
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name, phone or email…"
                    class="w-full border border-gray-300 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500"
                    x-model="filters.q">
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Gender</label>
                    <select name="gender" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" x-model="filters.gender">
                        <option value="">Any</option>
                        <option value="male" {{ request('gender')==='male'?'selected':'' }}>Male</option>
                        <option value="female" {{ request('gender')==='female'?'selected':'' }}>Female</option>
                        <option value="other" {{ request('gender')==='other'?'selected':'' }}>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Doctor</label>
                    <select name="doctor_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" x-model="filters.doctor_id">
                        <option value="">Any Doctor</option>
                        @foreach($doctors as $d)
                            <option value="{{ $d->id }}" {{ request('doctor_id')==$d->id?'selected':'' }}>{{ $d->user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Treatment Type</label>
                    <select name="treatment_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" x-model="filters.treatment_type">
                        <option value="">Any Type</option>
                        @foreach($treatmentTypes as $tt)
                            <option value="{{ $tt }}" {{ request('treatment_type')===$tt?'selected':'' }}>{{ $tt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Age Min</label>
                    <input type="number" name="age_min" value="{{ request('age_min') }}" min="1" max="120" placeholder="e.g. 18"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" x-model="filters.age_min">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Age Max</label>
                    <input type="number" name="age_max" value="{{ request('age_max') }}" min="1" max="120" placeholder="e.g. 65"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" x-model="filters.age_max">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Apply</button>
                    <a href="{{ route('patients.index') }}" class="px-3 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50" title="Clear filters">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Active Filter Chips --}}
    @if(count($activeFilters))
    <div class="flex flex-wrap gap-2 mb-4">
        @php
            $chipLabels = [
                'q'              => 'Search: ',
                'gender'         => 'Gender: ',
                'doctor_id'      => 'Doctor: ',
                'treatment_type' => 'Treatment: ',
                'age_min'        => 'Age ≥ ',
                'age_max'        => 'Age ≤ ',
            ];
            $doctorNames = $doctors->keyBy('id');
        @endphp
        @foreach($activeFilters as $key => $value)
        @php
            $label = ($chipLabels[$key] ?? $key.': ');
            $display = ($key === 'doctor_id' && isset($doctorNames[$value])) ? $doctorNames[$value]->user->name : $value;
            $params = array_merge(request()->except($key));
        @endphp
        <a href="{{ route('patients.index', $params) }}"
            class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium hover:bg-blue-200 transition-colors">
            {{ $label }}{{ $display }}
            <i class="fas fa-times text-xs opacity-70"></i>
        </a>
        @endforeach
        <a href="{{ route('patients.index') }}" class="inline-flex items-center gap-1 px-3 py-1 bg-red-100 text-red-600 rounded-full text-xs font-medium hover:bg-red-200">
            <i class="fas fa-times"></i> Clear all
        </a>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Patient</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">DOB / Age</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Gender</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Phone</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Blood Group</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Treatment</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Last Visit</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($patients as $patient)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="h-9 w-9 rounded-full bg-teal-100 flex items-center justify-center text-teal-700 font-semibold text-sm">
                                {{ strtoupper(substr($patient->first_name,0,1)) }}
                            </div>
                            <div>
                                <div class="font-medium text-gray-800">{{ $patient->full_name }}</div>
                                <div class="text-gray-400 text-xs">{{ $patient->email ?? '—' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-700">
                        {{ $patient->date_of_birth->format('M d, Y') }}
                        <span class="text-gray-400 text-xs">({{ $patient->age }} yrs)</span>
                    </td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $patient->gender==='male'?'bg-blue-100 text-blue-700':($patient->gender==='female'?'bg-pink-100 text-pink-700':'bg-gray-100 text-gray-700') }}">
                            {{ ucfirst($patient->gender) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-gray-700">{{ $patient->phone }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $patient->blood_group ?? '—' }}</td>
                    <td class="px-5 py-3">
                        @php
                            $assignedDoc = request('doctor_id')
                                ? $patient->doctors->firstWhere('id', request('doctor_id'))
                                : $patient->doctors->first();
                        @endphp
                        @if($assignedDoc && $assignedDoc->pivot->treatment_type)
                            <span class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full text-xs">{{ $assignedDoc->pivot->treatment_type }}</span>
                        @else
                            <span class="text-gray-400 text-xs">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-700 text-xs">
                        @php $lastAppt = $patient->appointments->first(); @endphp
                        @if($lastAppt)
                            <div class="font-medium">{{ $lastAppt->appointment_date->format('M d, Y') }}</div>
                            <div class="text-gray-400">{{ ucfirst($lastAppt->status) }}</div>
                        @else
                            <span class="text-gray-400">No visits</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2 justify-end">
                            <a href="{{ route('patients.show',$patient) }}" class="text-blue-600 hover:text-blue-800" title="View"><i class="fas fa-eye"></i></a>
                            @can('update',$patient)
                            <a href="{{ route('patients.edit',$patient) }}" class="text-yellow-600 hover:text-yellow-800" title="Edit"><i class="fas fa-edit"></i></a>
                            @endcan
                            @can('delete',$patient)
                            <form action="{{ route('patients.destroy',$patient) }}" method="POST" onsubmit="return confirm('Delete this patient?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-10 text-center text-gray-400">No patients found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100">{{ $patients->links() }}</div>
    </div>
</div>

@push('scripts')
<script>
function patientFilters() {
    return {
        showFilters: {{ count($activeFilters) ? 'true' : 'false' }},
        filters: {
            q:              '{{ request('q') }}',
            gender:         '{{ request('gender') }}',
            doctor_id:      '{{ request('doctor_id') }}',
            treatment_type: '{{ request('treatment_type') }}',
            age_min:        '{{ request('age_min') }}',
            age_max:        '{{ request('age_max') }}',
        },
        init() {}
    }
}
</script>
@endpush
</x-app-layout>
