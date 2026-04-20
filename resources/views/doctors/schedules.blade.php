<x-app-layout title="Doctor Schedule">
<div class="pt-4 max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('doctors.show',$doctor) }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Schedule — {{ $doctor->user->name }}</h2>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('doctors.schedules.store',$doctor) }}" method="POST" id="scheduleForm">
            @csrf
            <div id="scheduleRows" class="space-y-3">
                @foreach($doctor->schedules as $i => $s)
                <div class="schedule-row grid grid-cols-5 gap-2 items-center">
                    <select name="schedules[{{ $i }}][day_of_week]" class="border border-gray-300 rounded-lg px-2 py-2 text-sm">
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                            <option value="{{ $day }}" {{ $s->day_of_week===$day?'selected':'' }}>{{ $day }}</option>
                        @endforeach
                    </select>
                    <input type="time" name="schedules[{{ $i }}][start_time]" value="{{ $s->start_time }}" class="border border-gray-300 rounded-lg px-2 py-2 text-sm">
                    <input type="time" name="schedules[{{ $i }}][end_time]" value="{{ $s->end_time }}" class="border border-gray-300 rounded-lg px-2 py-2 text-sm">
                    <select name="schedules[{{ $i }}][slot_duration]" class="border border-gray-300 rounded-lg px-2 py-2 text-sm">
                        @foreach([15,20,30,45,60] as $dur)
                            <option value="{{ $dur }}" {{ $s->slot_duration==$dur?'selected':'' }}>{{ $dur }} min</option>
                        @endforeach
                    </select>
                    <button type="button" onclick="removeRow(this)" class="text-red-500 hover:text-red-700 text-sm"><i class="fas fa-trash"></i></button>
                </div>
                @endforeach
            </div>
            <button type="button" onclick="addRow()" class="mt-4 text-blue-600 text-sm hover:underline flex items-center gap-1">
                <i class="fas fa-plus-circle"></i> Add Day
            </button>
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('doctors.show',$doctor) }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">Save Schedule</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
let rowIndex = {{ $doctor->schedules->count() }};
function addRow() {
    const container = document.getElementById('scheduleRows');
    const days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
    const daysOptions = days.map(d => `<option value="${d}">${d}</option>`).join('');
    const durOptions = [15,20,30,45,60].map(d => `<option value="${d}" ${d===30?'selected':''}>${d} min</option>`).join('');
    const row = document.createElement('div');
    row.className = 'schedule-row grid grid-cols-5 gap-2 items-center';
    row.innerHTML = `
        <select name="schedules[${rowIndex}][day_of_week]" class="border border-gray-300 rounded-lg px-2 py-2 text-sm">${daysOptions}</select>
        <input type="time" name="schedules[${rowIndex}][start_time]" value="09:00" class="border border-gray-300 rounded-lg px-2 py-2 text-sm">
        <input type="time" name="schedules[${rowIndex}][end_time]" value="17:00" class="border border-gray-300 rounded-lg px-2 py-2 text-sm">
        <select name="schedules[${rowIndex}][slot_duration]" class="border border-gray-300 rounded-lg px-2 py-2 text-sm">${durOptions}</select>
        <button type="button" onclick="removeRow(this)" class="text-red-500 hover:text-red-700 text-sm"><i class="fas fa-trash"></i></button>`;
    container.appendChild(row);
    rowIndex++;
}
function removeRow(btn) { btn.closest('.schedule-row').remove(); }
</script>
@endpush
</x-app-layout>
