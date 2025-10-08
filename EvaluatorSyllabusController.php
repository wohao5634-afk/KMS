<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Syllabus;

class EvaluatorSyllabusController extends Controller
{
    public function index(Request $request)
    {
        $query = Syllabus::query(); // keep simple

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('course_code', 'LIKE', "%{$search}%")
                  ->orWhere('course_title', 'LIKE', "%{$search}%")
                  ->orWhere('semester', 'LIKE', "%{$search}%")
                  ->orWhere('academic_year', 'LIKE', "%{$search}%")
                  ->orWhere('department', 'LIKE', "%{$search}%")
                  ->orWhere('college', 'LIKE', "%{$search}%")
                  ->orWhere('campus', 'LIKE', "%{$search}%")
                  ->orWhere('instructor', 'LIKE', "%{$search}%");
            });
        }

        $syllabuses = $query->orderBy('created_at', 'desc')->get();
        return view('evaluator-syllabus', compact('syllabuses'));
    }

    public function comment(Request $request, $id)
    {
        $request->validate([
            // evaluator writes here (not dean)
            'evaluator_comment' => 'required|string|max:2000',
        ]);

        $syllabus = Syllabus::findOrFail($id);
        $syllabus->evaluator_comment = $request->evaluator_comment;

        // If still Pending, move to Returned so the Dean sees action needed
        if ($syllabus->status === 'Pending')

        $syllabus->save();

        return redirect()
            ->route('evaluator.syllabus', ['view' => request('view', 'pending')])
            ->with('success', 'Evaluator comment saved successfully.');
    }
}
