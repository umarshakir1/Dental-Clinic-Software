<x-app-layout title="New Invoice">
<div class="pt-4 max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('invoices.index') }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Create Invoice</h2>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('invoices.store') }}" method="POST" class="space-y-5" id="invoiceForm">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
                    <select name="patient_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select patient</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}" {{ old('patient_id')==$p->id?'selected':'' }}>{{ $p->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Appointment (optional)</label>
                    <select name="appointment_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">None</option>
                        @foreach($appointments as $a)
                            <option value="{{ $a->id }}" {{ (old('appointment_id',request('appointment_id'))==$a->id)?'selected':'' }}>
                                {{ $a->patient->full_name }} — {{ $a->appointment_date->format('M d, Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Invoice Items --}}
            <div>
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-semibold text-gray-700">Invoice Items <span class="text-red-500">*</span></label>
                    <button type="button" onclick="addItem()" class="text-blue-600 text-sm hover:underline flex items-center gap-1"><i class="fas fa-plus-circle"></i> Add Item</button>
                </div>
                <div id="itemRows" class="space-y-2">
                    <div class="item-row grid grid-cols-12 gap-2 items-center bg-gray-50 p-2 rounded-lg">
                        <div class="col-span-4">
                            <input type="text" name="items[0][description]" placeholder="Description" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm" required>
                        </div>
                        <div class="col-span-3">
                            <select name="items[0][treatment_id]" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm" onchange="fillPrice(this,0)">
                                <option value="">No treatment</option>
                                @foreach($treatments as $t)
                                    <option value="{{ $t->id }}" data-price="{{ $t->cost }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-2">
                            <input type="number" name="items[0][quantity]" value="1" min="1" placeholder="Qty" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm" oninput="recalc()" required>
                        </div>
                        <div class="col-span-2">
                            <input type="number" name="items[0][unit_price]" value="0" min="0" step="0.01" placeholder="Price" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm item-price" oninput="recalc()" required>
                        </div>
                        <div class="col-span-1 text-center">
                            <button type="button" onclick="removeItem(this)" class="text-red-500 hover:text-red-700"><i class="fas fa-trash text-xs"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Totals --}}
            <div class="grid grid-cols-2 gap-4 pt-3 border-t">
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Discount ($)</label>
                        <input type="number" name="discount" id="discount" value="0" min="0" step="0.01" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" oninput="recalc()">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tax ($)</label>
                        <input type="number" name="tax" id="tax" value="0" min="0" step="0.01" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" oninput="recalc()">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Not specified</option>
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="online">Online</option>
                        </select>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 flex flex-col justify-center space-y-2">
                    <div class="flex justify-between text-sm"><span class="text-gray-500">Subtotal</span><span id="subtotalDisp" class="font-medium">$0.00</span></div>
                    <div class="flex justify-between text-sm"><span class="text-gray-500">Discount</span><span id="discountDisp" class="font-medium text-red-500">-$0.00</span></div>
                    <div class="flex justify-between text-sm"><span class="text-gray-500">Tax</span><span id="taxDisp" class="font-medium">$0.00</span></div>
                    <div class="flex justify-between text-base font-bold border-t pt-2 mt-1"><span>Total</span><span id="totalDisp" class="text-blue-600">$0.00</span></div>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('invoices.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">Create Invoice</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
let itemIdx = 1;
const treatments = @json($treatments->keyBy('id'));

function fillPrice(sel, idx) {
    const tid = sel.value;
    if (tid && treatments[tid]) {
        const row = sel.closest('.item-row');
        row.querySelector('.item-price').value = treatments[tid].cost;
        recalc();
    }
}
function addItem() {
    const container = document.getElementById('itemRows');
    const tOpts = Object.values(treatments).map(t => `<option value="${t.id}" data-price="${t.cost}">${t.name}</option>`).join('');
    const row = document.createElement('div');
    row.className = 'item-row grid grid-cols-12 gap-2 items-center bg-gray-50 p-2 rounded-lg';
    row.innerHTML = `
        <div class="col-span-4"><input type="text" name="items[${itemIdx}][description]" placeholder="Description" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm" required></div>
        <div class="col-span-3"><select name="items[${itemIdx}][treatment_id]" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm" onchange="fillPrice(this,${itemIdx})"><option value="">No treatment</option>${tOpts}</select></div>
        <div class="col-span-2"><input type="number" name="items[${itemIdx}][quantity]" value="1" min="1" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm" oninput="recalc()" required></div>
        <div class="col-span-2"><input type="number" name="items[${itemIdx}][unit_price]" value="0" step="0.01" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm item-price" oninput="recalc()" required></div>
        <div class="col-span-1 text-center"><button type="button" onclick="removeItem(this)" class="text-red-500 hover:text-red-700"><i class="fas fa-trash text-xs"></i></button></div>`;
    container.appendChild(row);
    itemIdx++;
}
function removeItem(btn) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length > 1) { btn.closest('.item-row').remove(); recalc(); }
}
function fmt(n) { return '$' + parseFloat(n||0).toFixed(2); }
function recalc() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty   = parseFloat(row.querySelector('[name$="[quantity]"]').value)||0;
        const price = parseFloat(row.querySelector('.item-price').value)||0;
        subtotal += qty * price;
    });
    const discount = parseFloat(document.getElementById('discount').value)||0;
    const tax      = parseFloat(document.getElementById('tax').value)||0;
    const total    = subtotal - discount + tax;
    document.getElementById('subtotalDisp').textContent = fmt(subtotal);
    document.getElementById('discountDisp').textContent = '-' + fmt(discount);
    document.getElementById('taxDisp').textContent = fmt(tax);
    document.getElementById('totalDisp').textContent = fmt(total);
}
recalc();
</script>
@endpush
</x-app-layout>
