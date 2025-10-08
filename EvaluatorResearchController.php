<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FacultyResearch;

class EvaluatorResearchController extends Controller
{
    public function index(Request $request)
    {
        // Get ALL research submissions (no filtering)
        $query = FacultyResearch::query();

        // Filter by search if provided
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('author', 'like', "%$search%")
                  ->orWhere('research_area', 'like', "%$search%")
                  ->orWhere('abstract', 'like', "%$search%")
                  ->orWhere('keyword', 'like', "%$search%");
            });
        }

        // Get all research (JavaScript handles filtering)
        $researches = $query->orderBy('created_at', 'desc')->get();

        return view('evaluator-research', compact('researches'));
    }

// In your evaluator controller
public function Comment(Request $request, $id)
{
    $research = FacultyResearch::findOrFail($id);
    $research->evaluator_comment = $request->evaluator_comment;
    $research->save();
    
    return redirect()->back()->with('success', 'Evaluator comment saved successfully.');
}
}