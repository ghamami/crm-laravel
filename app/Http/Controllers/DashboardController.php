<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Task;
use App\Support\AccessActor;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function boss(): View
    {
        return view('boss', [
            'brandViewable' => AccessActor::current() ? AccessActor::canBrand('view') : true,
        ]);
    }

    public function admin(): View
    {
        return view('admin', [
            'brandViewable' => AccessActor::current() ? AccessActor::canBrand('view') : true,
        ]);
    }

    public function printReport(Report $report): View
    {
        $active = Task::where('is_done', false)->get();
        $overall = $active->isEmpty() ? 100 : (int) round($active->avg('progress'));

        return view('reports.print', [
            'report' => $report,
            'overallProgress' => $overall,
        ]);
    }
}
