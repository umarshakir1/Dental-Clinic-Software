<x-app-layout title="Patient Visit Report">
<div class="pt-4">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Patient Visit Report</h2>
        <a href="{{ route('reports.export.patient-visits', request()->query()) }}"
            class="ml-auto px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium flex items-center gap-2">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>

    <form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-5">
        <div class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Search Patient</label>
                <input type="text" name="q" value="{{ $search }}" placeholder="Name..."
                    class="border border-gray-300 rounded-lg pl-3 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white w-48">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Year</label>
                <select name="year" class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Doctor</label>
                <select name="doctor_id" class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="">All Doctors</option>
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}" {{ $doctorId==$d->id?'selected':'' }}>{{ $d->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">Apply</button>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">#</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Patient</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Gender / Age</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Total Visits</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Completed</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Completion %</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Last Visit</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($patients as $i => $patient)
                @php
                    $pct = $patient->total_visits > 0
                        ? round($patient->completed_visits / $patient->total_visits * 100)
                        : 0;
                    $lastAppt = $patient->appointments->first();
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-400 text-xs">{{ $patients->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-full bg-teal-100 flex items-center justify-center text-teal-700 font-semibold text-sm">
                                {{ strtoupper(substr($patient->first_name,0,1)) }}
                            </div>
                            <div>
                                <div class="font-medium text-gray-800">{{ $patient->full_name }}</div>
                                <div class="text-gray-400 text-xs">{{ $patient->phone }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $patient->gender==='male'?'bg-blue-100 text-blue-700':($patient->gender==='female'?'bg-pink-100 text-pink-700':'bg-gray-100 text-gray-700') }}">
                            {{ ucfirst($patient->gender) }}
                        </span>
                        <span class="text-gray-500 text-xs ml-1">{{ $patient->age }} yrs</span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <span class="text-lg font-bold {{ $patient->total_visits > 0 ? 'text-blue-600' : 'text-gray-300' }}">
                            {{ $patient->total_visits }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center text-green-600 font-semibold">{{ $patient->completed_visits }}</td>
                    <td class="px-5 py-3 text-center">
                        <div class="flex items-center gap-2 justify-center">
                            <div class="w-16 bg-gray-200 rounded-full h-1.5">
                                <div class="bg-blue-500 h-1.5 rounded-full" style="width:{{ $pct }}%"></div>
                            </div>
                            <span class="text-xs text-gray-600">{{ $pct }}%</span>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-sm">
                        @if($lastAppt)
                            <div class="text-gray-700">{{ $lastAppt->appointment_date->format('M d, Y') }}</div>
                            <div class="text-gray-400 text-xs">{{ ucfirst($lastAppt->status) }}</div>
                        @else
                            <span class="text-gray-400">No visits</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 hover:text-blue-800 text-xs">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-10 text-center text-gray-400">No patient data found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100">{{ $patients->links() }}</div>
    </div>
</div>
</x-app-layout>
