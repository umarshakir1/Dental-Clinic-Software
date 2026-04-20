<x-app-layout title="Appointment Calendar">
<div class="pt-4">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-gray-800">Appointment Calendar</h2>
        <a href="{{ route('appointments.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2"><i class="fas fa-plus"></i> Book Appointment</a>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <div id="calendar"></div>
    </div>
</div>
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const events = @json($appointments);
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: { left:'prev,next today', center:'title', right:'dayGridMonth,timeGridWeek,timeGridDay' },
        events: events,
        eventClick: function(info) {
            if (info.event.url) { info.jsEvent.preventDefault(); window.location.href = info.event.url; }
        },
        height: 700,
        eventTimeFormat: { hour:'2-digit', minute:'2-digit', hour12:false }
    });
    calendar.render();
});
</script>
@endpush
</x-app-layout>
