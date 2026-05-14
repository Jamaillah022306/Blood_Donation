<?php

namespace App\Http\Controllers;
use App\Models\BloodDonation;
use Barryvdh\DomPDF\Facade\Pdf;
class ReportController extends Controller
{
    public function index() {
        $total     =BloodDonation::sum('bags');
        $available =BloodDonation::where('status', 'available')->sum('bags');
        $used      =BloodDonation::where('status', 'used')->sum('bags');
        $expired   =BloodDonation::where('status', 'expired')->sum('bags');
        $byType    =BloodDonation::selectRaw(
            'blood_type, 
            count(*) as count,
            sum(bags) as total_bags,
            sum(case when status="available" then bags else 0 end) as avail_bags,
            sum(case when status="used" then bags else 0 end) as used_bags,
            sum(case when status="expired" then bags else 0 end) as expired_bags'
        )->groupBy('blood_type')->get();
        $donations = BloodDonation::latest()->get();
        return view('report.index', compact('total', 'available', 'used', 'expired', 'byType', 'donations'));
            
    }

    public function exportPDF() {
        $byType   =BloodDonation::selectRaw(
            'blood_type, 
            count(*) as count,
            sum(bags) as total_bags,
            sum(case when status="available" then bags else 0 end) as avail_bags,
            sum(case when status="used" then bags else 0 end) as used_bags,
            sum(case when status="expired" then bags else 0 end) as expired_bags'
        )->groupBy('blood_type')->get();
        $donations = BloodDonation::latest()->get();
        $date = now()->format('F d, Y');
        $pdf = Pdf::loadView('report.pdf', compact('byType', 'donations', 'date'));
        return $pdf->download('report.pdf');
    }
}
