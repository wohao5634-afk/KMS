<?php

namespace App\Http\Controllers;

use App\Models\Syllabus;
use Illuminate\Http\Request;

class DeanSyllabusController extends Controller
{
    public function index(Request $request)
    {
        $query = Syllabus::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('course_code', 'LIKE', "%{$search}%")
                  ->orWhere('course_title', 'LIKE', "%{$search}%")
                  ->orWhere('semester', 'LIKE', "%{$search}%")
                  ->orWhere('academic_year', 'LIKE', "%{$search}%")
                  ->orWhere('college', 'LIKE', "%{$search}%")
                  ->orWhere('campus', 'LIKE', "%{$search}%")
                  ->orWhere('instructor', 'LIKE', "%{$search}%");
            });
        }

        $syllabuses = $query->orderBy('created_at', 'desc')->get();

        return view('dean-syllabus', compact('syllabuses'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status'  => 'required|in:Pending,Approved,Returned',
            // name="comment" is kept for consistency with your research page
            'comment' => 'nullable|string|max:2000',
        ]);

        $syllabus = Syllabus::findOrFail($id);
        $syllabus->status = $request->status;

        // write to new dean_comment; keep legacy comment field in sync if it exists
        $syllabus->dean_comment = $request->comment;
        $syllabus->comment = $request->comment; // backward compatibility

        $syllabus->save();

        return redirect()->route('dean.syllabus', ['view' => request('view', 'pending')])
                         ->with('success', 'Syllabus updated successfully!');
    }

    public function download($id)
    {
        $syllabus = Syllabus::findOrFail($id);

        if (!$syllabus->file) {
            return redirect()->back()->with('error', 'No file found for this syllabus.');
        }

        $filePath = storage_path('app/public/syllabi/' . $syllabus->file);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found on server.');
        }

        return response()->download($filePath, $syllabus->file);
    }

    public function view($id)
    {
        $syllabus = Syllabus::findOrFail($id);

        if (!$syllabus->file) {
            return redirect()->back()->with('error', 'No file found for this syllabus.');
        }

        $filePath = storage_path('app/public/syllabi/' . $syllabus->file);

        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found on server.');
        }

        return response()->file($filePath);
    }
}
