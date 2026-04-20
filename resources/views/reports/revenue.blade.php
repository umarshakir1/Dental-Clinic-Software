<x-app-layout title="Revenue Report">
<div class="pt-4">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Revenue Report</h2>
        <a href="{{ route('reports.export.revenue', request()->query()) }}"
            class="ml-auto px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium flex items-center gap-2">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>

    <form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-5">
        <div class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Period</label>
                <select name="period" id="periodSel" onchange="toggleMonth()"
                    class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="monthly" {{ $period==='monthly'?'selected':'' }}>Monthly</option>
                    <option value="weekly"  {{ $period==='weekly' ?'selected':'' }}>Weekly</option>
                    <option value="daily"   {{ $period==='daily'  ?'selected':'' }}>Daily</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Year</label>
                <select name="year" class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div id="monthWrap" class="{{ $period==='daily'?'':'hidden' }}">
                <label class="block text-xs font-medium text-gray-600 mb-1">Month</label>
                <select name="month" class="border border-gray-300 rounded-lg pl-3 pr-8 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    @foreach($months as $m)
                        <option value="{{ $m }}" {{ $month==$m?'selected':'' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">Apply</button>
            </div>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
            <div class="text-xs text-gray-500 uppercase mb-1">Total Revenue ({{ $year }})</div>
            <div class="text-2xl font-bold text-gray-800">${{ number_format($totalRevenue,2) }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-red-400">
            <div class="text-xs text-gray-500 uppercase mb-1">Unpaid Invoices</div>
            <div class="text-2xl font-bold text-gray-800">${{ number_format($unpaidAmount,2) }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
            <div class="text-xs text-gray-500 uppercase mb-1">Total Invoices</div>
            <div class="text-2xl font-bold text-gray-800">{{ $data->sum('count') }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-700 mb-4">Revenue Chart</h3>
            <canvas id="revenueChart" height="120"></canvas>
        </div>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600">Period</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Invoices</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600">Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @php
                        $months = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    @endphp
                    @forelse($data as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 text-gray-700">
                            {{ $period==='monthly' ? ($months[$row->label] ?? $row->label) : 'Day '.$row->label }}
                        </td>
                        <td class="px-4 py-2 text-right text-gray-600">{{ $row->count }}</td>
                        <td class="px-4 py-2 text-right font-semibold text-green-700">${{ number_format($row->total,2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-4 py-8 text-center text-gray-400">No data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = @json($data->pluck('label'));
const values = @json($data->pluck('total'));
const months = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const period = '{{ $period }}';
const displayLabels = period === 'monthly' ? labels.map(l => months[l] || l)
                    : period === 'weekly'  ? labels.map(l => 'Week '+l)
                    : labels.map(l => 'Day '+l);
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: displayLabels,
        datasets: [{
            label: 'Revenue ($)',
            data: values,
            backgroundColor: 'rgba(16,185,129,0.7)',
            borderRadius: 6
        }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
function toggleMonth() {
    const sel = document.getElementById('periodSel').value;
    document.getElementById('monthWrap').classList.toggle('hidden', sel !== 'daily');
}
</script>
@endpush
</x-app-layout>
