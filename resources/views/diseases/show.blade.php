<x-app-layout title="Disease Details">
<div class="pt-4 max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('diseases.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">{{ $disease->name }}</h2>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('diseases.edit',$disease) }}" class="px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg text-sm"><i class="fas fa-edit mr-1"></i>Edit</a>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-gray-500">Category</span><div class="font-medium text-gray-800 mt-1">{{ $disease->category ?? '—' }}</div></div>
            <div><span class="text-gray-500">Treatments</span><div class="font-medium text-gray-800 mt-1">{{ $disease->treatments->count() }}</div></div>
        </div>
        @if($disease->description)
        <div><span class="text-sm text-gray-500">Description</span><p class="text-gray-700 mt-1">{{ $disease->description }}</p></div>
        @endif
        <div>
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-gray-700">Available Treatments</h3>
                <a href="{{ route('treatments.create') }}?disease_id={{ $disease->id }}" class="text-blue-600 text-sm hover:underline"><i class="fas fa-plus mr-1"></i>Add Treatment</a>
            </div>
            @if($disease->treatments->isEmpty())
                <p class="text-gray-400 text-sm">No treatments yet.</p>
            @else
            <div class="space-y-2">
                @foreach($disease->treatments as $t)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg text-sm">
                    <div>
                        <div class="font-medium text-gray-800">{{ $t->name }}</div>
                        @if($t->description)<div class="text-gray-500 text-xs">{{ Str::limit($t->description,60) }}</div>@endif
                    </div>
                    <div class="flex items-center gap-4 text-gray-600">
                        <span>${{ number_format($t->cost,2) }}</span>
                        <span>{{ $t->duration_minutes }} min</span>
                        <a href="{{ route('treatments.edit',$t) }}" class="text-yellow-600 hover:text-yellow-800"><i class="fas fa-edit"></i></a>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
</x-app-layout>
