<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;

class EvaluatorExamController extends Controller
{
    public function index(Request $request)
    {
        $query = Exam::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('course_code', 'LIKE', "%{$search}%")
                  ->orWhere('course_title', 'LIKE', "%{$search}%")
                  ->orWhere('exam_type', 'LIKE', "%{$search}%")
                  ->orWhere('semester', 'LIKE', "%{$search}%")
                  ->orWhere('academic_year', 'LIKE', "%{$search}%")
                  ->orWhere('college', 'LIKE', "%{$search}%")
                  ->orWhere('campus', 'LIKE', "%{$search}%")
                  ->orWhere('instructor', 'LIKE', "%{$search}%");
            });
        }

        $exams = $query->orderBy('created_at', 'desc')->get();
        return view('evaluator-exam', compact('exams'));
    }

    public function comment(Request $request, $id)
    {
        // Blade sends 'evaluator_comment'
        $request->validate([
            'evaluator_comment' => 'required|string|max:2000',
        ]);

        $exam = Exam::findOrFail($id);
        $exam->evaluator_comment = $request->evaluator_comment;
        $exam->save();

        return redirect()->route('evaluator.exam')
            ->with('success', 'Evaluator comment saved successfully.');
    }

    public function view($id)
    {
        $exam = Exam::findOrFail($id);
        $filePath = storage_path('app/public/' . $exam->file_path);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        return response()->file($filePath);
    }

    public function download($id)
    {
        $exam = Exam::findOrFail($id);
        $filePath = storage_path('app/public/' . $exam->file_path);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        return response()->download($filePath);
    }
}
