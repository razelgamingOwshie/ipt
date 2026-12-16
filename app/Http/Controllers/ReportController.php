<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function dailyCollection(Request $request)
    {
        $payments = null;
        $date = $request->query('date');

        if ($date) {
            $request->validate(['date' => 'date']);

            $payments = Payment::with(['paidPaymentSchedules.paymentSchedule.loan.debtor'])
                ->whereDate('paid_at', $date)
                ->orderBy('paid_at')
                ->get();
        }

        return view('reports.daily-collection', compact('payments', 'date'));
    }
}
