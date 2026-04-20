<x-app-layout title="Dashboard">

<div class="pt-4">

{{-- Stats Row --}}
@if($isDoctor)
<div class="bg-blue-50 border border-blue-200 rounded-xl px-5 py-3 mb-4 text-sm text-blue-700 flex items-center gap-2">
    <i class="fas fa-user-md"></i> Welcome, Dr. {{ $doctor->user->name }} — showing your personal dashboard.
</div>
@endif
<div class="grid grid-cols-2 {{ $isDoctor ? 'lg:grid-cols-3' : 'lg:grid-cols-4' }} gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4 border-l-4 border-blue-500">
        <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-xl"><i class="fas fa-users"></i></div>
        <div><div class="text-2xl font-bold text-gray-800">{{ $totalPatients }}</div><div class="text-xs text-gray-500 mt-0.5">{{ $isDoctor ? 'My Patients' : 'Total Patients' }}</div></div>
    </div>
    @unless($isDoctor)
    <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4 border-l-4 border-green-500">
        <div class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xl"><i class="fas fa-user-md"></i></div>
        <div><div class="text-2xl font-bold text-gray-800">{{ $totalDoctors }}</div><div class="text-xs text-gray-500 mt-0.5">Active Doctors</div></div>
    </div>
    @endunless
    <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4 border-l-4 border-yellow-500">
        <div class="h-12 w-12 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 text-xl"><i class="fas fa-calendar-day"></i></div>
        <div><div class="text-2xl font-bold text-gray-800">{{ $todayAppointments }}</div><div class="text-xs text-gray-500 mt-0.5">Today's Appointments</div></div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4 border-l-4 border-purple-500">
        <div class="h-12 w-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 text-xl"><i class="fas fa-clock"></i></div>
        <div><div class="text-2xl font-bold text-gray-800">{{ $pendingAppointments }}</div><div class="text-xs text-gray-500 mt-0.5">Pending Appointments</div></div>
    </div>
    @unless($isDoctor)
    <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4 border-l-4 border-green-600 col-span-2 lg:col-span-1">
        <div class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-700 text-xl"><i class="fas fa-dollar-sign"></i></div>
        <div><div class="text-2xl font-bold text-gray-800">${{ number_format($monthRevenue,2) }}</div><div class="text-xs text-gray-500 mt-0.5">This Month Revenue</div></div>
    </div>
    @endunless
</div>

{{-- Charts Row --}}
@if($isDoctor)
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-700 mb-4">Appointment Status</h3>
        <div style="position:relative;height:260px;">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
</div>
@else
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-700">Monthly Revenue ({{ now()->year }})</h3>
        </div>
        <canvas id="revenueChart" height="100"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-700 mb-4">Appointment Status</h3>
        <canvas id="statusChart" height="160"></canvas>
    </div>
</div>
@endif

{{-- Bottom Row --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    {{-- Recent Appointments --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-700">Recent Appointments</h3>
            <a href="{{ route('appointments.index') }}" class="text-blue-600 text-xs hover:underline">View all</a>
        </div>
        <div class="space-y-3">
            @forelse($recentAppointments as $appt)
            <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-3">
                    <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-semibold text-xs">{{ strtoupper(substr($appt->patient->first_name,0,1)) }}</div>
                    <div>
                        <div class="font-medium text-gray-800">{{ $appt->patient->full_name }}</div>
                        <div class="text-gray-500 text-xs">Dr. {{ $appt->doctor->user->name }} &bull; {{ $appt->appointment_date->format('M d') }}</div>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full text-xs font-medium
                    {{ $appt->status==='completed'?'bg-green-100 text-green-700':
                      ($appt->status==='confirmed'?'bg-blue-100 text-blue-700':
                      ($appt->status==='cancelled'?'bg-red-100 text-red-700':'bg-yellow-100 text-yellow-700')) }}">
                    {{ ucfirst($appt->status) }}
                </span>
            </div>
            @empty
            <p class="text-gray-400 text-sm">No appointments yet.</p>
            @endforelse
        </div>
    </div>

    @if($isDoctor)
    {{-- Doctor: appointment summary stats --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-700 mb-4">My Appointment Summary</h3>
        <div class="space-y-3">
            @foreach(['pending'=>'yellow','confirmed'=>'blue','completed'=>'green','cancelled'=>'red'] as $status => $color)
            <div class="flex items-center justify-between text-sm">
                <span class="capitalize text-gray-600">{{ $status }}</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-{{ $color }}-100 text-{{ $color }}-700">
                    {{ $appointmentStats[$status] ?? 0 }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @else
    {{-- Admin/Receptionist: Top Doctors --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-700">Top Doctors</h3>
            <a href="{{ route('doctors.index') }}" class="text-blue-600 text-xs hover:underline">View all</a>
        </div>
        <div class="space-y-3">
            @forelse($topDoctors as $doc)
            <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-3">
                    @if($doc->profile_image)
                        <img src="{{ Storage::url($doc->profile_image) }}" class="h-8 w-8 rounded-full object-cover">
                    @else
                        <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-semibold text-xs">{{ strtoupper(substr($doc->user->name,0,1)) }}</div>
                    @endif
                    <div>
                        <div class="font-medium text-gray-800">{{ $doc->user->name }}</div>
                        <div class="text-gray-500 text-xs">{{ $doc->specialization }}</div>
                    </div>
                </div>
                <span class="text-gray-600 font-semibold">{{ $doc->appointments_count }} appts</span>
            </div>
            @empty
            <p class="text-gray-400 text-sm">No doctors yet.</p>
            @endforelse
        </div>
    </div>
    @endif
</div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    @unless($isDoctor)
    const revenueData = @json(array_values($revenueChart));
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    new Chart(document.getElementById('revenueChart'), {
        type:'bar',
        data:{
            labels:months,
            datasets:[{label:'Revenue',data:revenueData,backgroundColor:'rgba(59,130,246,0.7)',borderRadius:6}]
        },
        options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
    });
    @endunless

    const statusData = @json($appointmentStats);
    const statusLabels = Object.keys(statusData).map(s=>s.charAt(0).toUpperCase()+s.slice(1));
    const statusValues = Object.values(statusData);
    new Chart(document.getElementById('statusChart'), {
        type:'doughnut',
        data:{
            labels:statusLabels,
            datasets:[{data:statusValues,backgroundColor:['#f59e0b','#10b981','#6366f1','#ef4444'],borderWidth:0}]
        },
        options:{maintainAspectRatio:false,plugins:{legend:{position:'bottom'}},cutout:'65%'}
    });
</script>
@endpush

</x-app-layout>
