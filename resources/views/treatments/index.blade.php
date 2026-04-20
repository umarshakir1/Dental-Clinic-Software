<x-app-layout title="Treatments">
<div class="pt-4">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-gray-800">Treatments</h2>
        <a href="{{ route('treatments.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2"><i class="fas fa-plus"></i> Add Treatment</a>
    </div>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Treatment</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Disease</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Cost</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Duration</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($treatments as $treatment)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="font-medium text-gray-800">{{ $treatment->name }}</div>
                        @if($treatment->description)<div class="text-xs text-gray-400">{{ Str::limit($treatment->description,60) }}</div>@endif
                    </td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full text-xs">{{ $treatment->disease->name }}</span>
                    </td>
                    <td class="px-5 py-3 font-semibold text-green-700">${{ number_format($treatment->cost,2) }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $treatment->duration_minutes }} min</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2 justify-end">
                            <a href="{{ route('treatments.show',$treatment) }}" class="text-blue-600 hover:text-blue-800"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('treatments.edit',$treatment) }}" class="text-yellow-600 hover:text-yellow-800"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('treatments.destroy',$treatment) }}" method="POST" onsubmit="return confirm('Delete this treatment?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">No treatments found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100">{{ $treatments->links() }}</div>
    </div>
</div>
</x-app-layout>
