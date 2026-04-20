<x-app-layout title="Treatment Details">
<div class="pt-4 max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('treatments.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">{{ $treatment->name }}</h2>
        <div class="ml-auto">
            <a href="{{ route('treatments.edit',$treatment) }}" class="px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg text-sm"><i class="fas fa-edit mr-1"></i>Edit</a>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-gray-500">Disease</span><div class="font-medium mt-1"><a href="{{ route('diseases.show',$treatment->disease) }}" class="text-blue-600 hover:underline">{{ $treatment->disease->name }}</a></div></div>
            <div><span class="text-gray-500">Cost</span><div class="font-bold text-green-700 text-lg mt-1">${{ number_format($treatment->cost,2) }}</div></div>
            <div><span class="text-gray-500">Duration</span><div class="font-medium mt-1">{{ $treatment->duration_minutes }} minutes</div></div>
            <div><span class="text-gray-500">Patients Treated</span><div class="font-medium mt-1">{{ $treatment->patients->count() }}</div></div>
        </div>
        @if($treatment->description)
        <div><span class="text-sm text-gray-500">Description</span><p class="text-gray-700 mt-1">{{ $treatment->description }}</p></div>
        @endif
        @if($treatment->patients->count())
        <div>
            <h3 class="font-semibold text-gray-700 mb-3">Recent Patients</h3>
            <div class="space-y-2">
                @foreach($treatment->patients->take(5) as $p)
                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg text-sm">
                    <a href="{{ route('patients.show',$p) }}" class="font-medium text-blue-600 hover:underline">{{ $p->full_name }}</a>
                    <span class="text-gray-400 text-xs">{{ $p->pivot->performed_at?->format('M d, Y') }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
</x-app-layout>
