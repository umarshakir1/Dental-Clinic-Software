<x-app-layout title="Prescriptions">
<div class="pt-4">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-gray-800">Prescriptions</h2>
        <a href="{{ route('prescriptions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2"><i class="fas fa-plus"></i> New Prescription</a>
    </div>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Patient</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Doctor</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Date</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Medicines</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($prescriptions as $rx)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $rx->patient->full_name }}</td>
                    <td class="px-5 py-3 text-gray-600">Dr. {{ $rx->doctor->user->name }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $rx->prescribed_at->format('M d, Y') }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $rx->items->count() }} medicine(s)</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3 justify-end">
                            <a href="{{ route('prescriptions.show',$rx) }}" class="text-blue-600 hover:text-blue-800"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('prescriptions.download',$rx) }}" class="text-green-600 hover:text-green-800"><i class="fas fa-file-pdf"></i></a>
                            <form action="{{ route('prescriptions.destroy',$rx) }}" method="POST" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">No prescriptions found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100">{{ $prescriptions->links() }}</div>
    </div>
</div>
</x-app-layout>
