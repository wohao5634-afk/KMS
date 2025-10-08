<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FacultyResearch;
use Illuminate\Support\Facades\Storage;

class DeanResearchController extends Controller
{
    /**
     * Show all faculty research with optional search and view filtering.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $view = $request->input('view', 'pending'); // default to pending

        $researches = FacultyResearch::query()
            ->when($search, function ($query) use ($search) {
                $like = "%{$search}%";
                $query->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                      ->orWhere('author', 'like', $like)
                      ->orWhere('research_area', 'like', $like)
                      ->orWhere('abstract', 'like', $like)
                      ->orWhere('keyword', 'like', $like);
                });
            })
            ->orderByDesc('created_at') // newest first
            ->get();

        return view('dean-research', compact('researches', 'search', 'view'));
    }

    /**
     * Update research status and comment.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status'  => 'required|in:Pending,Approved,Returned',
            'comment' => 'nullable|string',
        ]);

        $research = FacultyResearch::findOrFail($id);
        $research->status = $request->status;
        $research->comment = $request->comment;
        $research->save();

        // Redirect back to the same view
        $view = $research->status === 'Approved' ? 'approved' : 'pending';
        return redirect()->route('dean.research', ['view' => $view])
                         ->with('success', 'Research updated successfully.');
    }

    /**
     * Delete an approved research submission.
     */
    public function destroy($id)
    {
        $research = FacultyResearch::findOrFail($id);

        // Check if research is approved (additional security check)
        if ($research->status !== 'Approved') {
            return redirect()->route('dean.research')
                             ->with('error', 'Only approved research submissions can be deleted.');
        }

        // Delete the file from storage if it exists
        if ($research->file_path && Storage::exists('public/' . $research->file_path)) {
            Storage::delete('public/' . $research->file_path);
        }

        // Delete the research record
        $research->delete();

        return redirect()->route('dean.research', ['view' => 'approved'])
                         ->with('success', 'Research submission deleted successfully.');
    }
}