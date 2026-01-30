<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $reportSerices;

    public function __construct(ReportService $reportSerices) {
        $this->reportSerices = $reportSerices;
    }

    public function store(ReportRequest $request)
    {
        $validated = $request->validated();

        $image = $request->file('image');

        $userId = $request->user()->id;

        $report = $this->reportSerices->storeReport($validated, $image, $userId);

        return response()->json([
            'message' => 'Report created successfully',
            'report' => $report
        ], 201);
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $reports = $this->reportSerices->getUserReport($user);

        return ReportResource::collection($reports);
    }
    
    // Admin index
    public function adminIndex(Request $request)
    {
        $reports = $this->reportSerices->getAllReports($request);

        return ReportResource::collection($reports);        
    }
    
    public function update(UpdateReportRequest $request, Report $report)
    {
        $validated = $request->validated();

        $report = $this->reportSerices->updateReport($report, $validated);

        return response()->json([
            'message' => 'Report updated successfully',
            'report' => new ReportResource($report)
        ], 200);        
    }
}
