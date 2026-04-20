<x-app-layout title="Invoices">
<div class="pt-4">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-gray-800">Invoices</h2>
        <a href="{{ route('invoices.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2"><i class="fas fa-plus"></i> New Invoice</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-4 mb-4">
        <form method="GET" class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                <option value="">All Statuses</option>
                @foreach(['unpaid','paid','partial','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <select name="patient_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                <option value="">All Patients</option>
                @foreach($patients as $p)
                    <option value="{{ $p->id }}" {{ request('patient_id')==$p->id?'selected':'' }}>{{ $p->full_name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Filter</button>
            <a href="{{ route('invoices.index') }}" class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm text-center hover:bg-gray-50">Reset</a>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Invoice #</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Patient</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Total</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Status</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Payment</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Date</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($invoices as $inv)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono font-medium text-blue-600">
                        <a href="{{ route('invoices.show',$inv) }}" class="hover:underline">{{ $inv->invoice_number }}</a>
                    </td>
                    <td class="px-5 py-3 text-gray-800">{{ $inv->patient->full_name }}</td>
                    <td class="px-5 py-3 font-semibold text-gray-800">${{ number_format($inv->total,2) }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            {{ $inv->status==='paid'?'bg-green-100 text-green-700':($inv->status==='partial'?'bg-yellow-100 text-yellow-700':($inv->status==='cancelled'?'bg-red-100 text-red-700':'bg-gray-100 text-gray-700')) }}">
                            {{ ucfirst($inv->status) }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ $inv->payment_method ? ucfirst($inv->payment_method) : '—' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $inv->created_at->format('M d, Y') }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2 justify-end">
                            <a href="{{ route('invoices.show',$inv) }}" class="text-blue-600 hover:text-blue-800"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('invoices.download',$inv) }}" class="text-green-600 hover:text-green-800"><i class="fas fa-file-pdf"></i></a>
                            @if($inv->isUnpaid())
                            <form action="{{ route('invoices.destroy',$inv) }}" method="POST" onsubmit="return confirm('Delete invoice?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-10 text-center text-gray-400">No invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-3 border-t border-gray-100">{{ $invoices->withQueryString()->links() }}</div>
    </div>
</div>
</x-app-layout>
