<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Treatment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['patient', 'appointment']);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('patient_id')) $query->where('patient_id', $request->patient_id);
        $invoices = $query->latest()->paginate(15);
        $patients = Patient::orderBy('first_name')->get();
        return view('invoices.index', compact('invoices', 'patients'));
    }

    public function create()
    {
        $patients   = Patient::orderBy('first_name')->get();
        $treatments = Treatment::with('disease')->get();
        $appointments = Appointment::with('patient')->where('status', 'completed')->doesntHave('invoice')->get();
        return view('invoices.create', compact('patients', 'treatments', 'appointments'));
    }

    public function store(StoreInvoiceRequest $request)
    {
        $subtotal = collect($request->items)->sum(fn($i) => $i['quantity'] * $i['unit_price']);
        $discount = $request->discount ?? 0;
        $tax      = $request->tax ?? 0;
        $total    = $subtotal - $discount + $tax;

        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'patient_id'     => $request->patient_id,
            'appointment_id' => $request->appointment_id,
            'subtotal'       => $subtotal,
            'discount'       => $discount,
            'tax'            => $tax,
            'total'          => $total,
            'status'         => 'unpaid',
            'payment_method' => $request->payment_method,
            'notes'          => $request->notes,
        ]);

        foreach ($request->items as $item) {
            $invoice->items()->create([
                'treatment_id' => $item['treatment_id'] ?? null,
                'description'  => $item['description'],
                'quantity'     => $item['quantity'],
                'unit_price'   => $item['unit_price'],
                'total'        => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'appointment.doctor.user', 'items.treatment']);
        return view('invoices.show', compact('invoice'));
    }

    public function markPaid(Request $request, Invoice $invoice)
    {
        $request->validate(['payment_method' => 'required|in:cash,card,online']);
        $invoice->update([
            'status'         => 'paid',
            'payment_method' => $request->payment_method,
            'payment_date'   => today(),
        ]);
        return back()->with('success', 'Invoice marked as paid.');
    }

    public function download(Invoice $invoice)
    {
        $invoice->load(['patient', 'appointment.doctor.user', 'items.treatment']);
        $clinicName    = \App\Models\Setting::get('clinic_name', 'Dental Clinic');
        $clinicAddress = \App\Models\Setting::get('clinic_address', '');
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'clinicName', 'clinicAddress'));
        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }
}
