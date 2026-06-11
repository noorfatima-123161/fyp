<?php
// app/Http/Controllers/Admin/AiController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AiDiagnosisService;
use Illuminate\Http\Request;

class AiController extends Controller
{
    protected $aiService;

    public function __construct(AiDiagnosisService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index()
    {
        return view('admin.ai.symptom-checker');
    }

    public function diagnose(Request $request)
    {
        $request->validate(['symptoms' => 'required|string|min:5']);
        
        $result = $this->aiService->analyze($request->symptoms);
        
        return response()->json($result);
    }
}
