<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeanExamController extends Controller
{
    /**
     * Show all exams for the dean with optional search.
     */
    public function index(Request $request)
    {
        $query = Exam::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('exam_type', 'LIKE', "%{$search}%")
                  ->orWhere('course_code', 'LIKE', "%{$search}%")
                  ->orWhere('course_title', 'LIKE', "%{$search}%")
                  ->orWhere('semester', 'LIKE', "%{$search}%")
                  ->orWhere('academic_year', 'LIKE', "%{$search}%")
                  ->orWhere('college', 'LIKE', "%{$search}%")
                  ->orWhere('campus', 'LIKE', "%{$search}%")
                  ->orWhere('instructor', 'LIKE', "%{$search}%");
            });
        }

        $exams = $query->orderBy('created_at', 'desc')->get();

        return view('dean-exam', compact('exams'));
    }

    /**
     * Update exam status & dean comment.
     */
    public function update(Request $request, $id)
    {
        // Validate incoming values
        $data = $request->validate([
            'status'       => ['required', Rule::in(['Pending', 'Approved', 'Returned'])],
            'dean_comment' => ['nullable', 'string'],
        ]);

        $exam = Exam::findOrFail($id);

        // Map correctly to existing DB columns
        $exam->status       = $data['status'];
        $exam->dean_comment = $data['dean_comment'] ?? null;

        $exam->save();

        return redirect()
            ->route('dean.exam', ['view' => $request->input('view', 'pending')])
            ->with('success', 'Exam updated successfully.');
    }

    /**
     * Download attached exam file.
     */
    public function download($id)
    {
        $exam = Exam::findOrFail($id);

        if (!$exam->file_path) {
            return back()->with('error', 'No file found for this exam.');
        }

        $filePath = storage_path('app/public/exams/' . $exam->file_path);
        if (!file_exists($filePath)) {
            return back()->with('error', 'File not found on server.');
        }

        return response()->download($filePath, $exam->file_path);
    }

    /**
     * View exam file in browser.
     */
    public function view($id)
    {
        $exam = Exam::findOrFail($id);

        if (!$exam->file_path) {
            return back()->with('error', 'No file found for this exam.');
        }

        $filePath = storage_path('app/public/exams/' . $exam->file_path);
        if (!file_exists($filePath)) {
            return back()->with('error', 'File not found on server.');
        }

        return response()->file($filePath);
    }

    /**
     * (New) Delete an exam record – your UI already calls this.
     */
    public function destroy($id)
    {
        $exam = Exam::findOrFail($id);

        // (Optional) also delete the file from storage if desired
        // if ($exam->file_path) {
        //     @unlink(storage_path('app/public/exams/' . $exam->file_path));
        // }

        $exam->delete();

        return redirect()
            ->route('dean.exam')
            ->with('success', 'Exam deleted successfully.');
    }
}
