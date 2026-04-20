<x-app-layout title="Doctor Profile">
<div class="pt-4">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('doctors.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Doctor Profile</h2>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('doctors.schedules',$doctor) }}" class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm flex items-center gap-1.5"><i class="fas fa-calendar-alt"></i> Schedule</a>
            @can('update',$doctor)
            <a href="{{ route('doctors.edit',$doctor) }}" class="px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg text-sm flex items-center gap-1.5"><i class="fas fa-edit"></i> Edit</a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Profile Card --}}
        <div class="bg-white rounded-xl shadow-sm p-6 text-center">
            @if($doctor->profile_image)
                <img src="{{ Storage::url($doctor->profile_image) }}" class="h-24 w-24 rounded-full object-cover mx-auto mb-3">
            @else
                <div class="h-24 w-24 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-3xl font-bold mx-auto mb-3">
                    {{ strtoupper(substr($doctor->user->name,0,1)) }}
                </div>
            @endif
            <h3 class="font-bold text-gray-800 text-lg">{{ $doctor->user->name }}</h3>
            <p class="text-blue-600 text-sm font-medium">{{ $doctor->specialization }}</p>
            <span class="mt-2 inline-block px-2 py-0.5 rounded-full text-xs {{ $doctor->is_active?'bg-green-100 text-green-700':'bg-red-100 text-red-700' }}">
                {{ $doctor->is_active?'Active':'Inactive' }}
            </span>
            <div class="mt-4 space-y-2 text-sm text-gray-600 text-left">
                <div class="flex items-center gap-2"><i class="fas fa-envelope text-gray-400 w-4"></i>{{ $doctor->user->email }}</div>
                @if($doctor->phone)<div class="flex items-center gap-2"><i class="fas fa-phone text-gray-400 w-4"></i>{{ $doctor->phone }}</div>@endif
                <div class="flex items-center gap-2"><i class="fas fa-briefcase text-gray-400 w-4"></i>{{ $doctor->experience_years }} years exp.</div>
                <div class="flex items-center gap-2"><i class="fas fa-dollar-sign text-gray-400 w-4"></i>${{ number_format($doctor->consultation_fee,2) }} fee</div>
            </div>
            @if($doctor->bio)
            <p class="mt-4 text-sm text-gray-500 text-left">{{ $doctor->bio }}</p>
            @endif
        </div>

        {{-- Appointments & Schedule --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl shadow-sm p-5">
                <h3 class="font-semibold text-gray-700 mb-3">Weekly Schedule</h3>
                @if($doctor->schedules->isEmpty())
                    <p class="text-gray-400 text-sm">No schedule set. <a href="{{ route('doctors.schedules',$doctor) }}" class="text-blue-600 hover:underline">Set schedule</a></p>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach($doctor->schedules as $s)
                        <div class="border border-gray-200 rounded-lg p-2 text-xs">
                            <div class="font-semibold text-gray-700">{{ $s->day_of_week }}</div>
                            <div class="text-gray-500">{{ $s->start_time }} — {{ $s->end_time }}</div>
                            <div class="text-blue-500">{{ $s->slot_duration }} min slots</div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow-sm p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-gray-700">Recent Appointments</h3>
                    <a href="{{ route('appointments.index',['doctor_id'=>$doctor->id]) }}" class="text-blue-600 text-xs hover:underline">View all</a>
                </div>
                <div class="space-y-2">
                    @forelse($doctor->appointments->take(5) as $appt)
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-gray-50">
                        <div>
                            <span class="font-medium text-gray-800">{{ $appt->patient->full_name }}</span>
                            <span class="text-gray-400 ml-2 text-xs">{{ $appt->appointment_date->format('M d, Y') }} {{ substr($appt->appointment_time,0,5) }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium
                            {{ $appt->status==='completed'?'bg-green-100 text-green-700':($appt->status==='confirmed'?'bg-blue-100 text-blue-700':($appt->status==='cancelled'?'bg-red-100 text-red-700':'bg-yellow-100 text-yellow-700')) }}">
                            {{ ucfirst($appt->status) }}
                        </span>
                    </div>
                    @empty
                    <p class="text-gray-400 text-sm">No appointments yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
