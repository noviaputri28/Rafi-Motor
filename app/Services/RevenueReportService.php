<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\RevenueReport;
use Illuminate\Support\Facades\DB;

class RevenueReportService
{
    public function record(Payment $payment): RevenueReport
    {
        return DB::transaction(function () use ($payment) {
            $period = $payment->payment_date->format('Y-m');

            $report = RevenueReport::query()
                ->where('period', $period)
                ->lockForUpdate()
                ->first();

            if (! $report) {
                $report = RevenueReport::create([
                    'period' => $period,
                    'total_revenue' => 0,
                    'transaction_count' => 0,
                ]);
            }

            $report->total_revenue = (float) $report->total_revenue + (float) $payment->amount;
            $report->transaction_count = $report->transaction_count + 1;
            $report->save();

            $payment->update(['revenue_report_id' => $report->id]);

            return $report;
        });
    }
}
