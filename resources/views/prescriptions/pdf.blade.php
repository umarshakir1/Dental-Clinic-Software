<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Prescription #{{ $prescription->id }}</title>
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; margin: 0; padding: 20px; }
.header { border-bottom: 2px solid #1e40af; padding-bottom: 12px; margin-bottom: 16px; display: flex; justify-content: space-between; }
.clinic-name { font-size: 18px; font-weight: bold; color: #1e40af; }
.section { margin-bottom: 16px; }
.section-title { font-weight: bold; font-size: 11px; text-transform: uppercase; color: #6b7280; margin-bottom: 6px; border-bottom: 1px solid #e5e7eb; padding-bottom: 3px; }
.grid-2 { display: table; width: 100%; }
.col { display: table-cell; width: 50%; padding: 8px; background: #f9fafb; border: 1px solid #e5e7eb; }
table { width: 100%; border-collapse: collapse; margin-top: 8px; }
th { background: #eff6ff; text-align: left; padding: 7px 10px; font-weight: bold; font-size: 11px; border: 1px solid #dbeafe; color: #1e40af; }
td { padding: 6px 10px; border: 1px solid #e5e7eb; vertical-align: top; }
tr:nth-child(even) td { background: #f9fafb; }
.footer { margin-top: 30px; border-top: 1px dashed #d1d5db; padding-top: 12px; text-align: right; }
.rx-symbol { font-size: 32px; color: #1e40af; font-style: italic; }
.notes { background: #eff6ff; border-left: 4px solid #1e40af; padding: 8px 12px; margin-bottom: 12px; border-radius: 4px; }
</style>
</head>
<body>
<div class="header">
    <div>
        <div class="rx-symbol">Rx</div>
        <div class="clinic-name">{{ \App\Models\Setting::get('clinic_name','Dental Clinic') }}</div>
        <div style="color:#6b7280;font-size:11px;">{{ \App\Models\Setting::get('clinic_address') }}</div>
        <div style="color:#6b7280;font-size:11px;">{{ \App\Models\Setting::get('clinic_phone') }}</div>
    </div>
    <div style="text-align:right;">
        <div style="font-weight:bold;color:#1e40af;">PRESCRIPTION</div>
        <div>Ref #: {{ str_pad($prescription->id, 6, '0', STR_PAD_LEFT) }}</div>
        <div>Date: {{ $prescription->prescribed_at->format('M d, Y') }}</div>
    </div>
</div>

<div class="section">
    <div class="grid-2">
        <div class="col">
            <div class="section-title">Patient</div>
            <strong>{{ $prescription->patient->full_name }}</strong><br>
            Age: {{ $prescription->patient->age }} yrs &bull; {{ ucfirst($prescription->patient->gender) }}<br>
            Phone: {{ $prescription->patient->phone }}
            @if($prescription->patient->allergies)
            <br><span style="color:#dc2626;font-weight:bold;">⚠ Allergies: {{ $prescription->patient->allergies }}</span>
            @endif
        </div>
        <div class="col" style="margin-left:4px;">
            <div class="section-title">Prescribing Doctor</div>
            <strong>Dr. {{ $prescription->doctor->user->name }}</strong><br>
            {{ $prescription->doctor->specialization }}<br>
            {{ $prescription->doctor->user->email }}
        </div>
    </div>
</div>

@if($prescription->notes)
<div class="notes">{{ $prescription->notes }}</div>
@endif

<div class="section">
    <div class="section-title">Prescribed Medicines</div>
    <table>
        <thead>
            <tr>
                <th style="width:5%">#</th>
                <th style="width:25%">Medicine</th>
                <th style="width:15%">Dosage</th>
                <th style="width:15%">Frequency</th>
                <th style="width:15%">Duration</th>
                <th style="width:25%">Instructions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescription->items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $item->medicine_name }}</strong></td>
                <td>{{ $item->dosage }}</td>
                <td>{{ $item->frequency }}</td>
                <td>{{ $item->duration }}</td>
                <td style="font-size:11px;color:#6b7280;">{{ $item->instructions ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="footer">
    <p style="margin:0;font-weight:bold;">Dr. {{ $prescription->doctor->user->name }}</p>
    <p style="margin:0;color:#6b7280;font-size:11px;">{{ $prescription->doctor->specialization }}</p>
    <div style="margin-top:20px;border-top:1px solid #333;width:160px;display:inline-block;"></div>
    <p style="margin:2px 0 0;color:#6b7280;font-size:10px;">Doctor's Signature</p>
</div>
</body>
</html>
