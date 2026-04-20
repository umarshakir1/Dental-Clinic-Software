<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Disease;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Treatment;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function revenue(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $year   = $request->get('year', now()->year);
        $month  = $request->get('month', now()->month);

        if ($period === 'daily') {
            $data = Invoice::where('status', 'paid')
                ->whereYear('payment_date', $year)
                ->whereMonth('payment_date', $month)
                ->selectRaw('DAY(payment_date) as label, SUM(total) as total, COUNT(*) as count')
                ->groupBy('label')->orderBy('label')->get();
        } elseif ($period === 'weekly') {
            $data = Invoice::where('status', 'paid')
                ->whereYear('payment_date', $year)
                ->selectRaw('WEEK(payment_date, 1) as label, SUM(total) as total, COUNT(*) as count')
                ->groupBy('label')->orderBy('label')->get();
        } else {
            $data = Invoice::where('status', 'paid')
                ->whereYear('payment_date', $year)
                ->selectRaw('MONTH(payment_date) as label, SUM(total) as total, COUNT(*) as count')
                ->groupBy('label')->orderBy('label')->get();
        }

        $totalRevenue = Invoice::where('status', 'paid')->whereYear('payment_date', $year)->sum('total');
        $unpaidAmount = Invoice::where('status', 'unpaid')->sum('total');
        $totalInvoices = Invoice::whereYear('created_at', $year)->count();
        $years         = range(now()->year - 4, now()->year);
        $months        = range(1, 12);

        return view('reports.revenue', compact('data', 'period', 'year', 'month', 'totalRevenue', 'unpaidAmount', 'totalInvoices', 'years', 'months'));
    }

    public function patientVisits(Request $request)
    {
        $search   = $request->get('q');
        $year     = $request->get('year', now()->year);
        $doctorId = $request->get('doctor_id');

        $patients = Patient::query()
            ->withCount(['appointments as total_visits' => fn($q) => $q->whereYear('appointment_date', $year)])
            ->withCount(['appointments as completed_visits' => fn($q) => $q->where('status', 'completed')->whereYear('appointment_date', $year)])
            ->with(['appointments' => fn($q) => $q->latest('appointment_date')->limit(1)])
            ->when($search, fn($q) => $q->where(fn($q2) => $q2->where('first_name', 'like', "%$search%")->orWhere('last_name', 'like', "%$search%")))
            ->when($doctorId, fn($q) => $q->whereHas('appointments', fn($q2) => $q2->where('doctor_id', $doctorId)))
            ->orderByDesc('total_visits')
            ->paginate(20)->withQueryString();

        $doctors = Doctor::with('user')->where('is_active', true)->get();
        $years   = range(now()->year - 4, now()->year);

        return view('reports.patient-visits', compact('patients', 'doctors', 'year', 'years', 'search', 'doctorId'));
    }

    public function doctorPerformance(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        $doctors = Doctor::with('user')
            ->withCount(['appointments as total_appointments' => fn($q) => $q->whereMonth('appointment_date', $month)->whereYear('appointment_date', $year)])
            ->withCount(['appointments as completed_appointments' => fn($q) => $q->where('status', 'completed')->whereMonth('appointment_date', $month)->whereYear('appointment_date', $year)])
            ->get()
            ->map(function ($d) {
                $d->revenue = Invoice::whereHas('appointment', fn($q) => $q->where('doctor_id', $d->id))
                    ->where('status', 'paid')->sum('total');
                return $d;
            });

        return view('reports.doctor-performance', compact('doctors', 'month', 'year'));
    }

    public function topDiseases()
    {
        $diseases = Disease::withCount(['treatments as patient_count' => fn($q) => $q->join('patient_treatment', 'treatments.id', '=', 'patient_treatment.treatment_id')])
            ->orderByDesc('patient_count')->take(10)->get();

        $topTreatments = Treatment::withCount(['patients'])
            ->with('disease')
            ->orderByDesc('patients_count')
            ->take(10)->get();

        return view('reports.top-diseases', compact('diseases', 'topTreatments'));
    }

    public function exportRevenue(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $year   = $request->get('year', now()->year);
        $month  = $request->get('month', now()->month);

        if ($period === 'daily') {
            $data = Invoice::where('status', 'paid')
                ->whereYear('payment_date', $year)->whereMonth('payment_date', $month)
                ->selectRaw('DAY(payment_date) as label, SUM(total) as total, COUNT(*) as count')
                ->groupBy('label')->orderBy('label')->get();
            $periodLabel = date('F', mktime(0,0,0,$month,1)) . " $year (Daily)";
        } else {
            $data = Invoice::where('status', 'paid')
                ->whereYear('payment_date', $year)
                ->selectRaw('MONTH(payment_date) as label, SUM(total) as total, COUNT(*) as count')
                ->groupBy('label')->orderBy('label')->get();
            $periodLabel = "$year (Monthly)";
        }

        $ss    = new Spreadsheet();
        $sheet = $ss->getActiveSheet()->setTitle('Revenue');

        $sheet->fromArray(['Period', 'Invoices', 'Revenue ($)'], null, 'A1');
        $this->styleHeader($sheet, 'A1:C1');
        $row = 2;
        foreach ($data as $d) {
            $label = $period === 'daily' ? "Day {$d->label}" : date('F', mktime(0,0,0,$d->label,1));
            $sheet->fromArray([$label, $d->count, number_format($d->total, 2)], null, "A{$row}");
            $row++;
        }
        $totalRevenue = Invoice::where('status', 'paid')->whereYear('payment_date', $year)->sum('total');
        $sheet->setCellValue("A{$row}", 'TOTAL');
        $sheet->setCellValue("C{$row}", number_format($totalRevenue, 2));
        $sheet->getStyle("A{$row}:C{$row}")->getFont()->setBold(true);
        foreach (range('A', 'C') as $col) { $sheet->getColumnDimension($col)->setAutoSize(true); }

        return $this->downloadXlsx($ss, "revenue-report-{$year}.xlsx");
    }

    public function exportDoctorPerformance(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        $doctors = Doctor::with('user')
            ->withCount(['appointments as total_appointments' => fn($q) => $q->whereMonth('appointment_date', $month)->whereYear('appointment_date', $year)])
            ->withCount(['appointments as completed_appointments' => fn($q) => $q->where('status', 'completed')->whereMonth('appointment_date', $month)->whereYear('appointment_date', $year)])
            ->get()->map(function ($d) {
                $d->revenue = Invoice::whereHas('appointment', fn($q) => $q->where('doctor_id', $d->id))
                    ->where('status', 'paid')->sum('total');
                return $d;
            });

        $ss    = new Spreadsheet();
        $sheet = $ss->getActiveSheet()->setTitle('Doctor Performance');

        $sheet->fromArray(['Doctor', 'Specialization', 'Total Appts', 'Completed', 'Completion %', 'Revenue ($)'], null, 'A1');
        $this->styleHeader($sheet, 'A1:F1');
        $row = 2;
        foreach ($doctors as $d) {
            $pct = $d->total_appointments > 0 ? round($d->completed_appointments / $d->total_appointments * 100, 1) : 0;
            $sheet->fromArray([
                $d->user->name ?? '—',
                $d->specialization ?? '—',
                $d->total_appointments,
                $d->completed_appointments,
                "{$pct}%",
                number_format($d->revenue, 2),
            ], null, "A{$row}");
            $row++;
        }
        foreach (range('A', 'F') as $col) { $sheet->getColumnDimension($col)->setAutoSize(true); }

        $monthName = date('F', mktime(0,0,0,$month,1));
        return $this->downloadXlsx($ss, "doctor-performance-{$monthName}-{$year}.xlsx");
    }

    public function exportTopDiseases()
    {
        $diseases = Disease::withCount(['treatments as patient_count' => fn($q) => $q->join('patient_treatment', 'treatments.id', '=', 'patient_treatment.treatment_id')])
            ->orderByDesc('patient_count')->take(10)->get();

        $topTreatments = Treatment::withCount(['patients'])->with('disease')
            ->orderByDesc('patients_count')->take(10)->get();

        $ss = new Spreadsheet();

        $sheet1 = $ss->getActiveSheet()->setTitle('Top Diseases');
        $sheet1->fromArray(['Rank', 'Disease', 'Patient Count'], null, 'A1');
        $this->styleHeader($sheet1, 'A1:C1');
        foreach ($diseases as $i => $d) {
            $sheet1->fromArray([$i + 1, $d->name, $d->patient_count], null, 'A' . ($i + 2));
        }
        foreach (range('A', 'C') as $col) { $sheet1->getColumnDimension($col)->setAutoSize(true); }

        $sheet2 = $ss->createSheet()->setTitle('Top Treatments');
        $sheet2->fromArray(['Rank', 'Treatment', 'Disease', 'Patient Count'], null, 'A1');
        $this->styleHeader($sheet2, 'A1:D1');
        foreach ($topTreatments as $i => $t) {
            $sheet2->fromArray([$i + 1, $t->name, $t->disease?->name ?? '—', $t->patients_count], null, 'A' . ($i + 2));
        }
        foreach (range('A', 'D') as $col) { $sheet2->getColumnDimension($col)->setAutoSize(true); }

        return $this->downloadXlsx($ss, 'top-diseases-treatments.xlsx');
    }

    public function treatmentReport(Request $request)
    {
        $year     = $request->get('year', now()->year);
        $diseaseId = $request->get('disease_id');

        $treatments = Treatment::with('disease')
            ->withCount(['patients as times_performed' => fn($q) =>
                $q->whereNotNull('patient_treatment.performed_at')
                  ->whereYear('patient_treatment.created_at', $year)
            ])
            ->withCount(['patients as unique_patients' => fn($q) =>
                $q->whereYear('patient_treatment.created_at', $year)
            ])
            ->when($diseaseId, fn($q) => $q->where('disease_id', $diseaseId))
            ->orderByDesc('times_performed')
            ->get();

        $totalRevenue = \DB::table('invoice_items')
            ->join('invoices', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->where('invoices.status', 'paid')
            ->whereYear('invoices.payment_date', $year)
            ->sum('invoice_items.total');

        $revenueByTreatment = \DB::table('invoice_items')
            ->join('invoices', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->where('invoices.status', 'paid')
            ->whereYear('invoices.payment_date', $year)
            ->whereNotNull('invoice_items.treatment_id')
            ->select('invoice_items.treatment_id', \DB::raw('SUM(invoice_items.total) as revenue'))
            ->groupBy('invoice_items.treatment_id')
            ->pluck('revenue', 'treatment_id');

        $diseases = Disease::orderBy('name')->get();
        $years    = range(now()->year - 4, now()->year);

        return view('reports.treatment', compact(
            'treatments', 'year', 'years', 'diseaseId', 'diseases', 'totalRevenue', 'revenueByTreatment'
        ));
    }

    public function exportTreatmentReport(Request $request)
    {
        $year      = $request->get('year', now()->year);
        $diseaseId = $request->get('disease_id');

        $treatments = Treatment::with('disease')
            ->withCount(['patients as times_performed' => fn($q) =>
                $q->whereYear('patient_treatment.created_at', $year)
            ])
            ->withCount(['patients as unique_patients' => fn($q) =>
                $q->whereYear('patient_treatment.created_at', $year)
            ])
            ->when($diseaseId, fn($q) => $q->where('disease_id', $diseaseId))
            ->orderByDesc('times_performed')
            ->get();

        $revenueByTreatment = \DB::table('invoice_items')
            ->join('invoices', 'invoices.id', '=', 'invoice_items.invoice_id')
            ->where('invoices.status', 'paid')
            ->whereYear('invoices.payment_date', $year)
            ->whereNotNull('invoice_items.treatment_id')
            ->select('invoice_items.treatment_id', \DB::raw('SUM(invoice_items.total) as revenue'))
            ->groupBy('invoice_items.treatment_id')
            ->pluck('revenue', 'treatment_id');

        $ss    = new Spreadsheet();
        $sheet = $ss->getActiveSheet()->setTitle("Treatments $year");
        $sheet->fromArray(['Treatment', 'Category', 'Base Cost', 'Times Performed', 'Unique Patients', 'Revenue'], null, 'A1');
        $this->styleHeader($sheet, 'A1:F1');

        $row = 2;
        foreach ($treatments as $t) {
            $sheet->fromArray([
                $t->name,
                $t->disease?->name ?? '—',
                '$' . number_format($t->cost, 2),
                $t->times_performed,
                $t->unique_patients,
                '$' . number_format($revenueByTreatment[$t->id] ?? 0, 2),
            ], null, "A{$row}");
            $row++;
        }
        foreach (range('A', 'F') as $col) { $sheet->getColumnDimension($col)->setAutoSize(true); }

        return $this->downloadXlsx($ss, "treatment-report-{$year}.xlsx");
    }

    public function exportPatientVisits(Request $request)
    {
        $year     = $request->get('year', now()->year);
        $search   = $request->get('q');
        $doctorId = $request->get('doctor_id');

        $patients = Patient::query()
            ->withCount(['appointments as total_visits' => fn($q) => $q->whereYear('appointment_date', $year)])
            ->withCount(['appointments as completed_visits' => fn($q) => $q->where('status', 'completed')->whereYear('appointment_date', $year)])
            ->with(['appointments' => fn($q) => $q->latest('appointment_date')->limit(1)])
            ->when($search, fn($q) => $q->where(fn($q2) => $q2->where('first_name', 'like', "%$search%")->orWhere('last_name', 'like', "%$search%")))
            ->when($doctorId, fn($q) => $q->whereHas('appointments', fn($q2) => $q2->where('doctor_id', $doctorId)))
            ->orderByDesc('total_visits')
            ->get();

        $ss    = new Spreadsheet();
        $sheet = $ss->getActiveSheet()->setTitle("Patient Visits $year");
        $sheet->fromArray(['Patient', 'Phone', 'Gender', 'Age', 'Total Visits', 'Completed', 'Last Visit'], null, 'A1');
        $this->styleHeader($sheet, 'A1:G1');

        $row = 2;
        foreach ($patients as $p) {
            $lastAppt = $p->appointments->first();
            $sheet->fromArray([
                $p->full_name,
                $p->phone,
                ucfirst($p->gender),
                $p->age,
                $p->total_visits,
                $p->completed_visits,
                $lastAppt ? $lastAppt->appointment_date->format('Y-m-d') : '—',
            ], null, "A{$row}");
            $row++;
        }
        foreach (range('A', 'G') as $col) { $sheet->getColumnDimension($col)->setAutoSize(true); }

        return $this->downloadXlsx($ss, "patient-visits-{$year}.xlsx");
    }

    private function styleHeader($sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
    }

    private function downloadXlsx(Spreadsheet $ss, string $filename)
    {
        $writer = new Xlsx($ss);
        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control'       => 'max-age=0',
        ]);
    }
}
