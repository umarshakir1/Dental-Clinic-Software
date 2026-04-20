<x-app-layout title="Invoice">
<div class="pt-4 max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('invoices.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">{{ $invoice->invoice_number }}</h2>
        <div class="ml-auto flex gap-2">
            @if($invoice->isUnpaid() || $invoice->isPartial())
            <button onclick="document.getElementById('payModal').classList.remove('hidden')" class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm flex items-center gap-1.5">
                <i class="fas fa-check-circle"></i> Mark Paid
            </button>
            @endif
            <a href="{{ route('invoices.download',$invoice) }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm flex items-center gap-1.5"><i class="fas fa-file-pdf"></i> PDF</a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        {{-- Header --}}
        <div class="flex justify-between items-start border-b pb-5 mb-5">
            <div>
                <h3 class="font-bold text-blue-800 text-xl">{{ \App\Models\Setting::get('clinic_name','Dental Clinic') }}</h3>
                <p class="text-gray-500 text-sm">{{ \App\Models\Setting::get('clinic_address') }}</p>
                <p class="text-gray-500 text-sm">{{ \App\Models\Setting::get('clinic_phone') }}</p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-gray-800">INVOICE</div>
                <div class="font-mono text-blue-600 font-semibold mt-1">{{ $invoice->invoice_number }}</div>
                <div class="mt-2">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                        {{ $invoice->status==='paid'?'bg-green-100 text-green-700':($invoice->status==='partial'?'bg-yellow-100 text-yellow-700':($invoice->status==='cancelled'?'bg-red-100 text-red-700':'bg-gray-100 text-gray-700')) }}">
                        {{ strtoupper($invoice->status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Patient & Appointment --}}
        <div class="grid grid-cols-2 gap-4 mb-5">
            <div>
                <div class="text-xs font-semibold text-gray-500 uppercase mb-1">Bill To</div>
                <div class="font-semibold text-gray-800">{{ $invoice->patient->full_name }}</div>
                <div class="text-sm text-gray-600">{{ $invoice->patient->phone }}</div>
                @if($invoice->patient->email)<div class="text-sm text-gray-600">{{ $invoice->patient->email }}</div>@endif
            </div>
            <div class="text-right">
                <div class="text-xs font-semibold text-gray-500 uppercase mb-1">Details</div>
                <div class="text-sm text-gray-700">Created: {{ $invoice->created_at->format('M d, Y') }}</div>
                @if($invoice->payment_date)<div class="text-sm text-gray-700">Paid: {{ $invoice->payment_date->format('M d, Y') }}</div>@endif
                @if($invoice->payment_method)<div class="text-sm text-gray-700">Method: {{ ucfirst($invoice->payment_method) }}</div>@endif
                @if($invoice->appointment)<div class="text-sm text-gray-700">Dr. {{ $invoice->appointment->doctor->user->name }}</div>@endif
            </div>
        </div>

        {{-- Items --}}
        <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden mb-5">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-4 py-2 font-semibold text-gray-600 border-b">Description</th>
                    <th class="text-left px-4 py-2 font-semibold text-gray-600 border-b">Treatment</th>
                    <th class="text-right px-4 py-2 font-semibold text-gray-600 border-b">Qty</th>
                    <th class="text-right px-4 py-2 font-semibold text-gray-600 border-b">Unit Price</th>
                    <th class="text-right px-4 py-2 font-semibold text-gray-600 border-b">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($invoice->items as $item)
                <tr>
                    <td class="px-4 py-2 text-gray-800">{{ $item->description }}</td>
                    <td class="px-4 py-2 text-gray-600">{{ $item->treatment?->name ?? '—' }}</td>
                    <td class="px-4 py-2 text-right text-gray-700">{{ $item->quantity }}</td>
                    <td class="px-4 py-2 text-right text-gray-700">${{ number_format($item->unit_price,2) }}</td>
                    <td class="px-4 py-2 text-right font-medium text-gray-800">${{ number_format($item->total,2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totals --}}
        <div class="flex justify-end">
            <div class="w-64 space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Subtotal</span><span>${{ number_format($invoice->subtotal,2) }}</span></div>
                @if($invoice->discount > 0)<div class="flex justify-between text-red-600"><span>Discount</span><span>-${{ number_format($invoice->discount,2) }}</span></div>@endif
                @if($invoice->tax > 0)<div class="flex justify-between"><span class="text-gray-500">Tax</span><span>${{ number_format($invoice->tax,2) }}</span></div>@endif
                <div class="flex justify-between font-bold text-base border-t pt-2"><span>Total</span><span class="text-blue-600">${{ number_format($invoice->total,2) }}</span></div>
            </div>
        </div>

        @if($invoice->notes)
        <div class="mt-4 bg-gray-50 rounded-lg p-3 text-sm text-gray-600">{{ $invoice->notes }}</div>
        @endif
    </div>
</div>

{{-- Pay Modal --}}
<div id="payModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-80">
        <h3 class="font-bold text-gray-800 mb-4">Mark as Paid</h3>
        <form action="{{ route('invoices.pay',$invoice) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method <span class="text-red-500">*</span></label>
                <select name="payment_method" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                    <option value="online">Online</option>
                </select>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('payModal').classList.add('hidden')" class="flex-1 border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm">Cancel</button>
                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Confirm</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
