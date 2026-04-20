<x-app-layout title="Appointments">
<div class="pt-4">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Appointments</h2>
            <p class="text-sm text-gray-500">Manage all appointments</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('appointments.calendar') }}" class="px-3 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm flex items-center gap-1.5 hover:bg-gray-50"><i class="fas fa-calendar-alt"></i> Calendar</a>
            <button type="button" onclick="document.getElementById('walkInModal').classList.remove('hidden')"
                class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="fas fa-walking"></i> Walk-in
            </button>
            <a href="{{ route('appointments.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2"><i class="fas fa-plus"></i> Book Appointment</a>
        </div>
    </div>

    {{-- Always-visible Doctor Quick Filter (hidden for doctor role) --}}
    @unless(auth()->user()->hasRole('doctor'))
    <div class="bg-white rounded-xl shadow-sm px-5 py-3 mb-4 flex items-center gap-3">
        <span class="text-sm font-medium text-gray-600 whitespace-nowrap"><i class="fas fa-user-md mr-1 text-blue-500"></i> Filter by Doctor:</span>
        <form method="GET" action="{{ route('appointments.index') }}" class="flex items-center gap-2 flex-1">
            @foreach(request()->except(['doctor_id','page']) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach
            <select name="doctor_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 min-w-[220px]">
                <option value="">All Doctors</option>
                @foreach($doctors as $d)
                    <option value="{{ $d->id }}" {{ request('doctor_id')==$d->id ? 'selected' : '' }}>
                        {{ $d->user->name }} — {{ $d->specialization }}
                    </option>
                @endforeach
            </select>
            @if(request('doctor_id'))
            @php $selDoc = $doctors->firstWhere('id', request('doctor_id')); @endphp
            @if($selDoc)
            <a href="{{ route('appointments.index', request()->except('doctor_id')) }}"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium hover:bg-blue-200">
                Dr. {{ $selDoc->user->name }}
                <i class="fas fa-times text-xs"></i>
            </a>
            @endif
            @endif
        </form>
    </div>
    @endunless

    {{-- Filter Panel (Alpine) --}}
    <div x-data="apptFilters()" x-init="init()">
        <div class="bg-white rounded-xl shadow-sm p-4 mb-4">
            <div class="flex items-center gap-3 mb-3">
                {{-- Search --}}
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <form method="GET" id="searchForm">
                        @foreach(request()->except('q','page') as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search patient name or phone…"
                            class="w-full border border-gray-300 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500"
                            @keydown.enter="$el.closest('form').submit()">
                    </form>
                </div>
                <button @click="open = !open"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 flex items-center gap-1.5"
                    :class="open ? 'bg-blue-50 border-blue-300 text-blue-700' : ''">
                    <i class="fas fa-sliders-h text-xs"></i> Filters
                    @if(count($activeFilters))
                        <span class="bg-blue-600 text-white rounded-full w-4 h-4 flex items-center justify-center text-xs">{{ count($activeFilters) }}</span>
                    @endif
                </button>
            </div>

            <div x-show="open" x-transition>
                <form method="GET" action="{{ route('appointments.index') }}" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                    @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Any</option>
                            @foreach(['pending','confirmed','completed','cancelled'] as $s)
                                <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Visit Type</label>
                        <select name="visit_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Any</option>
                            <option value="appointment" {{ request('visit_type')==='appointment'?'selected':'' }}>Appointment</option>
                            <option value="walk_in" {{ request('visit_type')==='walk_in'?'selected':'' }}>Walk-in</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Doctor</label>
                        <select name="doctor_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Any Doctor</option>
                            @foreach($doctors as $d)
                                <option value="{{ $d->id }}" {{ request('doctor_id')==$d->id?'selected':'' }}>{{ $d->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Date From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Date To</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Apply</button>
                        <a href="{{ route('appointments.index') }}" class="px-3 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50" title="Clear">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Active Filter Chips --}}
        @if(count($activeFilters))
        <div class="flex flex-wrap gap-2 mb-4">
            @php
                $apptChipLabels = [
                    'q'          => 'Search: ',
                    'status'     => 'Status: ',
                    'visit_type' => 'Type: ',
                    'doctor_id'  => 'Doctor: ',
                    'date_from'  => 'From: ',
                    'date_to'    => 'To: ',
                    'date'       => 'Date: ',
                ];
                $docNames = $doctors->keyBy('id');
            @endphp
            @foreach($activeFilters as $key => $val)
            @php
                $lbl  = $apptChipLabels[$key] ?? $key.': ';
                $disp = ($key === 'doctor_id' && isset($docNames[$val])) ? $docNames[$val]->user->name : $val;
                $rem  = request()->except($key);
            @endphp
            <a href="{{ route('appointments.index', $rem) }}"
                class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium hover:bg-blue-200">
                {{ $lbl }}{{ $disp }} <i class="fas fa-times text-xs opacity-70"></i>
            </a>
            @endforeach
            <a href="{{ route('appointments.index') }}" class="inline-flex items-center gap-1 px-3 py-1 bg-red-100 text-red-600 rounded-full text-xs font-medium hover:bg-red-200">
                <i class="fas fa-times"></i> Clear all
            </a>
        </div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Patient</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Doctor</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Date & Time</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Type</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($appointments as $appt)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <a href="{{ route('patients.show',$appt->patient) }}" class="font-medium text-gray-800 hover:text-blue-600">{{ $appt->patient->full_name }}</a>
                    </td>
                    <td class="px-5 py-3 text-gray-700">Dr. {{ $appt->doctor->user->name }}</td>
                    <td class="px-5 py-3 text-gray-700">
                        {{ $appt->appointment_date->format('M d, Y') }}
                        <span class="text-gray-400 ml-1">{{ substr($appt->appointment_time,0,5) }}</span>
                        @if($appt->checked_in_at)
                            <div class="text-xs text-green-600"><i class="fas fa-check-circle mr-0.5"></i>Checked in {{ $appt->checked_in_at->format('H:i') }}</div>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        @if($appt->isWalkIn())
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700"><i class="fas fa-walking mr-0.5"></i>Walk-in</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700"><i class="fas fa-calendar-check mr-0.5"></i>Appointment</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            {{ $appt->status==='completed'?'bg-green-100 text-green-700':($appt->status==='confirmed'?'bg-blue-100 text-blue-700':($appt->status==='cancelled'?'bg-red-100 text-red-700':'bg-yellow-100 text-yellow-700')) }}">
                            {{ ucfirst($appt->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2 justify-end">
                            <a href="{{ route('appointments.show',$appt) }}" class="text-blue-600 hover:text-blue-800" title="View"><i class="fas fa-eye"></i></a>
                            @if(!$appt->isCancelled() && !$appt->isCompleted())
                            <a href="{{ route('appointments.edit',$appt) }}" class="text-yellow-600 hover:text-yellow-800" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('appointments.cancel',$appt) }}" method="POST" onsubmit="return confirm('Cancel this appointment?')">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Cancel"><i class="fas fa-times-circle"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100">{{ $appointments->withQueryString()->links() }}</div>
    </div>
</div>

{{-- Walk-in Modal --}}
<div id="walkInModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md mx-4">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-2">
                <div class="h-8 w-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">
                    <i class="fas fa-walking text-sm"></i>
                </div>
                <h3 class="font-bold text-gray-800">Walk-in Check-in</h3>
            </div>
            <button type="button" onclick="document.getElementById('walkInModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('appointments.walk-in') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
                <select name="patient_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Select patient</option>
                    @foreach(\App\Models\Patient::orderBy('first_name')->get() as $p)
                        <option value="{{ $p->id }}">{{ $p->full_name }} — {{ $p->phone }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Doctor <span class="text-red-500">*</span></label>
                <select name="doctor_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Select doctor</option>
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}">{{ $d->user->name }} — {{ $d->specialization }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date <span class="text-red-500">*</span></label>
                <input type="date" name="appointment_date" value="{{ today()->format('Y-m-d') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Reason <span class="text-xs text-gray-400">(optional)</span></label>
                <input type="text" name="reason" placeholder="e.g. Tooth pain" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex gap-3 pt-1">
                <button type="button" onclick="document.getElementById('walkInModal').classList.add('hidden')"
                    class="flex-1 border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Cancel</button>
                <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                    <i class="fas fa-check mr-1"></i>Check In
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function apptFilters() {
    return {
        open: {{ count($activeFilters) ? 'true' : 'false' }},
        init() {}
    }
}
</script>
@endpush
</x-app-layout>
