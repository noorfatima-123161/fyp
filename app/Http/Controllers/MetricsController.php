<?php
namespace App\Http\Controllers;

use App\Models\EmergencyCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MetricsController extends Controller
{
    // Return JSON data for metrics charts
    public function data(Request $request)
    {
        // Prepare last 7 days labels (Mon..Sun relative)
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $labels[] = $day->format('D');

            // Compute average response minutes for cases created that day and discharged
            $avg = EmergencyCase::whereDate('created_at', $day->toDateString())
                    ->where('status', 'discharged')
                    ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, updated_at)) as avg_response')
                    ->value('avg_response');

            // Normalize null to 0
            $data[] = $avg ? round((float)$avg, 2) : 0;
        }

        // Basic summary
        $summary = [
            'average' => $data ? round(array_sum($data) / max(1, count(array_filter($data, fn($v) => $v > 0))), 2) : 0,
            'total_emergencies' => EmergencyCase::where('created_at', '>=', now()->subDays(7))->count()
        ];

        return response()->json([
            'labels' => $labels,
            'data' => $data,
            'summary' => $summary,
        ]);
    }
}
