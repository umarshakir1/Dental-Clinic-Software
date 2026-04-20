<x-app-layout title="Doctors">
<div class="pt-4">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Doctors</h2>
            <p class="text-sm text-gray-500">Manage clinic doctors</p>
        </div>
        @can('create',\App\Models\Doctor::class)
        <a href="{{ route('doctors.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Doctor
        </a>
        @endcan
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Doctor</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Specialization</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Phone</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Fee</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Status</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($doctors as $doctor)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            @if($doctor->profile_image)
                                <img src="{{ Storage::url($doctor->profile_image) }}" class="h-9 w-9 rounded-full object-cover">
                            @else
                                <div class="h-9 w-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-semibold">
                                    {{ strtoupper(substr($doctor->user->name,0,1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="font-medium text-gray-800">{{ $doctor->user->name }}</div>
                                <div class="text-gray-500 text-xs">{{ $doctor->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-700">{{ $doctor->specialization }}</td>
                    <td class="px-5 py-3 text-gray-700">{{ $doctor->phone ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-700">${{ number_format($doctor->consultation_fee,2) }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $doctor->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $doctor->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2 justify-end">
                            <a href="{{ route('doctors.show',$doctor) }}" class="text-blue-600 hover:text-blue-800" title="View"><i class="fas fa-eye"></i></a>
                            @can('update',$doctor)
                            <a href="{{ route('doctors.edit',$doctor) }}" class="text-yellow-600 hover:text-yellow-800" title="Edit"><i class="fas fa-edit"></i></a>
                            @endcan
                            @can('delete',$doctor)
                            <form action="{{ route('doctors.destroy',$doctor) }}" method="POST" onsubmit="return confirm('Delete this doctor?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-400">No doctors found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100">{{ $doctors->links() }}</div>
    </div>
</div>
</x-app-layout>
