<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Invoice {{ $invoice->invoice_number }}</title>
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; margin: 0; padding: 24px; }
.header { display: table; width: 100%; margin-bottom: 24px; border-bottom: 3px solid #1e40af; padding-bottom: 16px; }
.header-left { display: table-cell; }
.header-right { display: table-cell; text-align: right; vertical-align: top; }
.clinic-name { font-size: 20px; font-weight: bold; color: #1e40af; }
.invoice-title { font-size: 26px; font-weight: bold; color: #1f2937; letter-spacing: 2px; }
.invoice-num { font-size: 14px; color: #1e40af; font-weight: bold; margin-top: 4px; }
.status-badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
.status-paid { background: #d1fae5; color: #065f46; }
.status-unpaid { background: #f3f4f6; color: #374151; }
.section { display: table; width: 100%; margin-bottom: 20px; }
.col-left { display: table-cell; width: 50%; vertical-align: top; }
.col-right { display: table-cell; width: 50%; vertical-align: top; text-align: right; }
.label { font-size: 10px; font-weight: bold; text-transform: uppercase; color: #6b7280; margin-bottom: 4px; }
table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
th { background: #1e40af; color: white; padding: 8px 12px; text-align: left; font-size: 11px; }
th.right { text-align: right; }
td { padding: 7px 12px; border-bottom: 1px solid #e5e7eb; font-size: 12px; }
td.right { text-align: right; }
tr:nth-child(even) td { background: #f9fafb; }
.totals { float: right; width: 240px; }
.total-row { display: table; width: 100%; padding: 4px 0; }
.total-label { display: table-cell; color: #6b7280; }
.total-val { display: table-cell; text-align: right; }
.total-grand { font-size: 15px; font-weight: bold; color: #1e40af; border-top: 2px solid #1e40af; padding-top: 6px; margin-top: 4px; }
.footer { margin-top: 40px; text-align: center; color: #9ca3af; font-size: 10px; border-top: 1px dashed #d1d5db; padding-top: 12px; }
</style>
</head>
<body>
<div class="header">
    <div class="header-left">
        <div class="clinic-name">{{ $clinicName }}</div>
        <div style="color:#6b7280;font-size:11px;margin-top:3px;">{{ $clinicAddress }}</div>
        <div style="color:#6b7280;font-size:11px;">{{ \App\Models\Setting::get('clinic_phone') }}</div>
        <div style="color:#6b7280;font-size:11px;">{{ \App\Models\Setting::get('clinic_email') }}</div>
    </div>
    <div class="header-right">
        <div class="invoice-title">INVOICE</div>
        <div class="invoice-num">{{ $invoice->invoice_number }}</div>
        <div style="margin-top:6px;">
            <span class="status-badge {{ $invoice->isPaid() ? 'status-paid' : 'status-unpaid' }}">{{ $invoice->status }}</span>
        </div>
        <div style="color:#6b7280;font-size:11px;margin-top:6px;">Issued: {{ $invoice->created_at->format('M d, Y') }}</div>
        @if($invoice->payment_date)
        <div style="color:#6b7280;font-size:11px;">Paid: {{ $invoice->payment_date->format('M d, Y') }}</div>
        @endif
    </div>
</div>

<div class="section">
    <div class="col-left">
        <div class="label">Bill To</div>
        <strong>{{ $invoice->patient->full_name }}</strong><br>
        Phone: {{ $invoice->patient->phone }}<br>
        @if($invoice->patient->email)Email: {{ $invoice->patient->email }}<br>@endif
        @if($invoice->patient->address){{ $invoice->patient->address }}@endif
    </div>
    <div class="col-right">
        @if($invoice->appointment)
        <div class="label">Doctor</div>
        Dr. {{ $invoice->appointment->doctor->user->name }}<br>
        {{ $invoice->appointment->doctor->specialization }}<br>
        Visit: {{ $invoice->appointment->appointment_date->format('M d, Y') }}
        @endif
        @if($invoice->payment_method)
        <div style="margin-top:8px;">
        <div class="label">Payment Method</div>
        {{ ucfirst($invoice->payment_method) }}
        </div>
        @endif
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Description</th>
            <th>Treatment</th>
            <th class="right">Qty</th>
            <th class="right">Unit Price</th>
            <th class="right">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->items as $i => $item)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $item->description }}</td>
            <td>{{ $item->treatment?->name ?? '—' }}</td>
            <td class="right">{{ $item->quantity }}</td>
            <td class="right">${{ number_format($item->unit_price,2) }}</td>
            <td class="right"><strong>${{ number_format($item->total,2) }}</strong></td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="totals">
    <div class="total-row"><div class="total-label">Subtotal</div><div class="total-val">${{ number_format($invoice->subtotal,2) }}</div></div>
    @if($invoice->discount > 0)
    <div class="total-row"><div class="total-label" style="color:#dc2626;">Discount</div><div class="total-val" style="color:#dc2626;">-${{ number_format($invoice->discount,2) }}</div></div>
    @endif
    @if($invoice->tax > 0)
    <div class="total-row"><div class="total-label">Tax</div><div class="total-val">${{ number_format($invoice->tax,2) }}</div></div>
    @endif
    <div class="total-row total-grand"><div class="total-label">TOTAL</div><div class="total-val">${{ number_format($invoice->total,2) }}</div></div>
</div>

@if($invoice->notes)
<div style="margin-top:60px;background:#f9fafb;padding:10px;border-left:4px solid #1e40af;border-radius:4px;font-size:11px;color:#6b7280;">
    <strong>Notes:</strong> {{ $invoice->notes }}
</div>
@endif

<div class="footer">
    Thank you for choosing {{ $clinicName }}. Please contact us if you have any questions.<br>
    {{ \App\Models\Setting::get('clinic_email') }} | {{ \App\Models\Setting::get('clinic_phone') }}
</div>
</body>
</html>
