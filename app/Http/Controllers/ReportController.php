<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MachineType;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $data = DashboardController::analytics($request);
        $data['tickets'] = $this->tickets($request);

        return view('reports.index', $data);
    }

    public function pdf(Request $request)
    {
        $data = DashboardController::analytics($request);
        $data['tickets'] = $this->tickets($request);
        $data['customerName'] = $data['f']['customer_id'] ? Customer::find($data['f']['customer_id'])?->name : 'Semua pelanggan';
        $data['typeName'] = $data['f']['machine_type_id'] ? MachineType::find($data['f']['machine_type_id'])?->label() : 'Semua tipe mesin';

        return Pdf::loadView('pdf.summary', $data)->setPaper('a4')
            ->download('Laporan Pemeliharaan '.$data['f']['from']->format('Y-m-d').' sd '.$data['f']['to']->format('Y-m-d').'.pdf');
    }

    private function tickets(Request $request)
    {
        $f = DashboardController::filters($request);

        return (new \App\Services\Kpi($f['from'], $f['to'], $f['customer_id'], $f['machine_type_id']))
            ->tickets()->with('machine.type', 'customer', 'technician')->latest('reported_at')->get();
    }
}
