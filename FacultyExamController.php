<?php
// app/Http/Controllers/FacultyExamController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Models\Exam;

class FacultyExamController extends Controller
{
    public function index(Request $request)
    {
        $query = Exam::where('user_id', Auth::id())->orderBy('exam_id', 'desc');

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('course_code', 'like', "%{$search}%")
                  ->orWhere('course_title', 'like', "%{$search}%")
                  ->orWhere('instructor', 'like', "%{$search}%")
                  ->orWhere('college', 'like', "%{$search}%")
                  ->orWhere('campus', 'like', "%{$search}%")
                  ->orWhere('semester', 'like', "%{$search}%")
                  ->orWhere('academic_year', 'like', "%{$search}%")
                  ->orWhere('exam_type', 'like', "%{$search}%");
            });
        }

        $exams = $query->get();
        return view('faculty-exam', compact('exams'));
    }

    public function store(Request $request)
    {
        $rules = [
            'course_code'   => [
                'required', 'string', 'min:2', 'max:255',
                function ($attribute, $value, $fail) {
                    $t = trim($value ?? '');
                    if (!preg_match('/[A-Za-z]/', $t) || !preg_match('/\d/', $t)) {
                        return $fail('Course code must include letters and numbers.');
                    }
                    if (!preg_match('/^[A-Za-z]{2,10}(?:[ -]?\d{1,4})(?:[A-Za-z0-9-]{0,4})?$/', $t)) {
                        return $fail('Course code must look like ABC 123 or ABC-123.');
                    }
                },
            ],
            'course_title'  => [
                'required', 'string', 'min:2', 'max:255',
                function ($attribute, $value, $fail) {
                    $t = trim($value ?? '');
                    if (!preg_match('/[A-Za-z]/', $t)) {
                        return $fail('Course title must contain letters.');
                    }
                    if (!preg_match('/\S+\s+\S+/', $t)) {
                        return $fail('Course title must be multiple words (e.g., "Data Structures").');
                    }
                    if (preg_match('/[A-Za-z]{30,}/', $t)) {
                        return $fail('Course title contains an excessively long unbroken word.');
                    }
                    if (preg_match('/(.)\1{5,}/u', $t)) {
                        return $fail('Course title appears to contain excessive repeated characters.');
                    }
                    $alnum = preg_replace('/[^A-Za-z0-9]/u', '', $t);
                    $len = mb_strlen($alnum);
                    if ($len >= 10) {
                        $chars = preg_split('//u', mb_strtolower($alnum), -1, PREG_SPLIT_NO_EMPTY);
                        $unique = count(array_unique($chars));
                        $ratio = $len > 0 ? $unique / $len : 1;
                        if ($ratio < 0.3) {
                            return $fail('Course title appears too repetitive. Please enter a meaningful title.');
                        }
                    }
                },
            ],
            'exam_type'     => ['required', 'string', 'max:50', 'in:TQM,TQF,TOSM,TOSF'],
            'semester'      => ['required', 'string', 'in:1st Semester,2nd Semester,Mid Semester'],
            'academic_year' => [
                'required', 'string', 'max:50', 'regex:/^\d{4}-\d{4}$/',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/^(\d{4})-(\d{4})$/', (string)$value, $m)) {
                        return;
                    }
                    $y1 = (int)$m[1];
                    $y2 = (int)$m[2];
                    if ($y2 !== $y1 + 1) {
                        return $fail('Academic years must be consecutive (e.g., 2023-2024).');
                    }
                },
            ],
            'campus'        => ['required', 'string', 'in:Caramoan,Goa,Lagonoy,Sagnay,Salogon,San Jose,Tinambac', 'max:255'],
            'college'       => [
                'required', 'string', 'max:255',
                function ($attribute, $value, $fail) use ($request) {
                    $campus = $request->input('campus');
                    $map = $this->allowedCollegesByCampus();
                    if (!$campus || !isset($map[$campus]) || !in_array($value, $map[$campus], true)) {
                        return $fail('Please select a valid college for the chosen campus.');
                    }
                },
            ],
            'submission_type' => ['required', 'string', 'in:test_questions,tos'],
            'file'          => ['required', 'mimes:pdf,doc,docx', 'max:10240'],
        ];

        $messages = [
            'course_code.required'   => 'Please enter the course code.',
            'course_code.min'        => 'Course code must be at least :min characters.',
            'course_title.required'  => 'Please enter the course title.',
            'course_title.min'       => 'Course title must be at least :min characters.',
            'exam_type.required'     => 'Please select the exam type.',
            'exam_type.in'           => 'Invalid exam type selected.',
            'semester.required'      => 'Please select a semester.',
            'semester.in'            => 'Please select a valid semester.',
            'academic_year.required' => 'Please enter the academic year.',
            'academic_year.regex'    => 'Academic year format must be YYYY-YYYY.',
            'campus.required'        => 'Please select a campus.',
            'campus.in'              => 'Please select a valid campus.',
            'college.required'       => 'Please select a college.',
            'submission_type.required'=> 'Submission type is required.',
            'submission_type.in'     => 'Invalid submission type.',
            'file.required'          => 'Please upload your file.',
            'file.mimes'             => 'File must be a PDF, DOC, or DOCX.',
            'file.max'               => 'File size must not exceed 10MB.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        // Cross-field validation: exam_type must match submission_type
        $validator->after(function($v) use ($request) {
            $sub = $request->input('submission_type');
            $type = $request->input('exam_type');
            if ($sub === 'test_questions' && !in_array($type, ['TQM','TQF'])) {
                $v->errors()->add('exam_type', 'Invalid exam type for Test Questions. Must be TQM or TQF.');
            }
            if ($sub === 'tos' && !in_array($type, ['TOSM','TOSF'])) {
                $v->errors()->add('exam_type', 'Invalid exam type for Table of Specification. Must be TOSM or TOSF.');
            }
        });

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('active_form', $request->input('submission_type'));
        }

        try {
            $path = $request->file('file')->store('exams/' . date('Y/m'), 'public');

            Exam::create([
                'user_id'       => Auth::id(),
                'course_code'   => $request->course_code,
                'course_title'  => $request->course_title,
                'exam_type'     => $request->exam_type,
                'semester'      => $request->semester,
                'academic_year' => $request->academic_year,
                'campus'        => $request->campus,
                'college'       => $request->college,
                'instructor'    => Auth::user()->name,
                'file_path'     => $path,
                'status'        => 'Pending',
            ]);

            $successMessage = $request->submission_type === 'test_questions'
                ? 'Test Question submitted successfully'
                : 'Table of Specification submitted successfully';

            return redirect()->route('faculty.exam')->with('success', $successMessage);

        } catch (\Exception $e) {
            \Log::error('Exam submission failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to submit exam. Please try again.');
        }
    }

    public function view($id)
    {
        $exam = Exam::where('exam_id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        if (!Storage::disk('public')->exists($exam->file_path)) {
            return redirect()->route('faculty.exam')->with('error', 'File not found.');
        }
        
        return response()->file(storage_path('app/public/' . $exam->file_path));
    }

    public function download($id)
    {
        $exam = Exam::where('exam_id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        if (!Storage::disk('public')->exists($exam->file_path)) {
            return redirect()->route('faculty.exam')->with('error', 'File not found.');
        }
        
        $fileExtension = pathinfo($exam->file_path, PATHINFO_EXTENSION);
        $filename = $exam->exam_type . '_' . preg_replace('/[^A-Za-z0-9\-]/', '', $exam->course_code) . '_' . $exam->academic_year . '_' . str_replace(' ', '', $exam->semester) . '.' . $fileExtension;
        
        return Storage::disk('public')->download($exam->file_path, $filename);
    }

    public function edit($id)
    {
        $exam = Exam::where('exam_id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($exam->status !== 'Returned') {
            return redirect()->route('faculty.exam')->with('error', 'You can only edit returned exams.');
        }
        return view('faculty-exam-edit', compact('exam'));
    }

    public function update(Request $request, $id)
    {
        $exam = Exam::where('exam_id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($exam->status !== 'Returned') {
            return redirect()->route('faculty.exam')->with('error', 'You can only update returned exams.');
        }

        $rules = [
            'course_code'   => [
                'required', 'string', 'min:2', 'max:255',
                function ($attribute, $value, $fail) {
                    $t = trim($value ?? '');
                    if (!preg_match('/[A-Za-z]/', $t) || !preg_match('/\d/', $t)) {
                        return $fail('Course code must include letters and numbers.');
                    }
                    if (!preg_match('/^[A-Za-z]{2,10}(?:[ -]?\d{1,4})(?:[A-Za-z0-9-]{0,4})?$/', $t)) {
                        return $fail('Course code must look like ABC 123 or ABC-123.');
                    }
                },
            ],
            'course_title'  => [
                'required', 'string', 'min:2', 'max:255',
                function ($attribute, $value, $fail) {
                    $t = trim($value ?? '');
                    if (!preg_match('/[A-Za-z]/', $t)) {
                        return $fail('Course title must contain letters.');
                    }
                    if (!preg_match('/\S+\s+\S+/', $t)) {
                        return $fail('Course title must be multiple words (e.g., "Data Structures").');
                    }
                    if (preg_match('/[A-Za-z]{30,}/', $t)) {
                        return $fail('Course title contains an excessively long unbroken word.');
                    }
                    if (preg_match('/(.)\1{5,}/u', $t)) {
                        return $fail('Course title appears to contain excessive repeated characters.');
                    }
                    $alnum = preg_replace('/[^A-Za-z0-9]/u', '', $t);
                    $len = mb_strlen($alnum);
                    if ($len >= 10) {
                        $chars = preg_split('//u', mb_strtolower($alnum), -1, PREG_SPLIT_NO_EMPTY);
                        $unique = count(array_unique($chars));
                        $ratio = $len > 0 ? $unique / $len : 1;
                        if ($ratio < 0.3) {
                            return $fail('Course title appears too repetitive. Please enter a meaningful title.');
                        }
                    }
                },
            ],
            'exam_type'     => ['required', 'string', 'max:50', 'in:TQM,TQF,TOSM,TOSF'],
            'semester'      => ['required', 'string', 'in:1st Semester,2nd Semester,Mid Semester'],
            'academic_year' => [
                'required', 'string', 'max:50', 'regex:/^\d{4}-\d{4}$/',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/^(\d{4})-(\d{4})$/', (string)$value, $m)) {
                        return;
                    }
                    $y1 = (int)$m[1];
                    $y2 = (int)$m[2];
                    if ($y2 !== $y1 + 1) {
                        return $fail('Academic years must be consecutive (e.g., 2023-2024).');
                    }
                },
            ],
            'campus'        => ['required', 'string', 'in:Caramoan,Goa,Lagonoy,Sagnay,Salogon,San Jose,Tinambac', 'max:255'],
            'college'       => [
                'required', 'string', 'max:255',
                function ($attribute, $value, $fail) use ($request) {
                    $campus = $request->input('campus');
                    $map = $this->allowedCollegesByCampus();
                    if (!$campus || !isset($map[$campus]) || !in_array($value, $map[$campus], true)) {
                        return $fail('Please select a valid college for the chosen campus.');
                    }
                },
            ],
            'file'          => ['nullable', 'mimes:pdf,doc,docx', 'max:10240'],
        ];

        $messages = [
            'course_code.required'   => 'Please enter the course code.',
            'course_code.min'        => 'Course code must be at least :min characters.',
            'course_title.required'  => 'Please enter the course title.',
            'course_title.min'       => 'Course title must be at least :min characters.',
            'exam_type.required'     => 'Please select the exam type.',
            'exam_type.in'           => 'Invalid exam type selected.',
            'semester.required'      => 'Please select a semester.',
            'semester.in'            => 'Please select a valid semester.',
            'academic_year.required' => 'Please enter the academic year.',
            'academic_year.regex'    => 'Academic year format must be YYYY-YYYY.',
            'campus.required'        => 'Please select a campus.',
            'campus.in'              => 'Please select a valid campus.',
            'college.required'       => 'Please select a college.',
            'file.mimes'             => 'File must be a PDF, DOC, or DOCX.',
            'file.max'               => 'File size must not exceed 10MB.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        $validator->after(function($v) use ($request) {
            $type = $request->input('exam_type');
            if (!in_array($type, ['TQM','TQF','TOSM','TOSF'], true)) {
                $v->errors()->add('exam_type', 'Invalid exam type.');
            }
        });

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('active_form', 'edit')
                ->with('open_edit_id', $id);
        }

        try {
            if ($request->hasFile('file')) {
                if ($exam->file_path && Storage::disk('public')->exists($exam->file_path)) {
                    Storage::disk('public')->delete($exam->file_path);
                }
                $path = $request->file('file')->store('exams/' . date('Y/m'), 'public');
                $exam->file_path = $path;
            }

            $exam->update([
                'course_code'   => $request->course_code,
                'course_title'  => $request->course_title,
                'exam_type'     => $request->exam_type,
                'semester'      => $request->semester,
                'academic_year' => $request->academic_year,
                'campus'        => $request->campus,
                'college'       => $request->college,
                'status'        => 'Pending',
                'dean_comment'  => null,
            ]);

            return redirect()->route('faculty.exam')->with('success', 'Exam updated and resubmitted successfully!');

        } catch (\Exception $e) {
            \Log::error('Exam update failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Failed to update exam. Please try again.');
        }
    }

    public function destroy($id)
    {
        $exam = Exam::where('exam_id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        if ($exam->status === 'Approved') {
            return redirect()->route('faculty.exam')->with('error', 'You cannot delete approved exams.');
        }
        
        try {
            if ($exam->file_path && Storage::disk('public')->exists($exam->file_path)) {
                Storage::disk('public')->delete($exam->file_path);
            }
            $exam->delete();

            return redirect()->route('faculty.exam')->with('success', 'Exam deleted successfully!');

        } catch (\Exception $e) {
            \Log::error('Exam deletion failed: ' . $e->getMessage());
            return redirect()->route('faculty.exam')->with('error', 'Failed to delete exam. Please try again.');
        }
    }

    public function getExamStatistics()
    {
        $userId = Auth::id();
        
        $statistics = [
            'total_submissions' => Exam::where('user_id', $userId)->count(),
            'approved_count' => Exam::where('user_id', $userId)->where('status', 'Approved')->count(),
            'pending_count' => Exam::where('user_id', $userId)->where('status', 'Pending')->count(),
            'returned_count' => Exam::where('user_id', $userId)->where('status', 'Returned')->count(),
            'test_questions_count' => Exam::where('user_id', $userId)->whereIn('exam_type', ['TQM', 'TQF'])->count(),
            'tos_count' => Exam::where('user_id', $userId)->whereIn('exam_type', ['TOSM', 'TOSF'])->count(),
            'recent_submissions' => Exam::where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(['exam_id', 'exam_type', 'course_code', 'status', 'created_at'])
        ];
        
        return $statistics;
    }

    public function getExamsByType(Request $request)
    {
        $type = $request->get('type');
        $status = $request->get('status');
        
        $query = Exam::where('user_id', Auth::id())->orderBy('exam_id', 'desc');
        
        if ($type === 'test_questions') {
            $query->whereIn('exam_type', ['TQM', 'TQF']);
        } elseif ($type === 'tos') {
            $query->whereIn('exam_type', ['TOSM', 'TOSF']);
        }

        if ($status) {
            $query->where('status', $status);
        }
        
        $exams = $query->get();
        
        return response()->json([
            'success' => true,
            'exams' => $exams,
            'count' => $exams->count(),
            'message' => 'Exams retrieved successfully'
        ]);
    }

    public function getExamDetails($id)
    {
        $exam = Exam::where('exam_id', $id)->where('user_id', Auth::id())->first();
        
        if (!$exam) {
            return response()->json([
                'success' => false,
                'message' => 'Exam not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'exam' => $exam,
            'submission_type' => in_array($exam->exam_type, ['TQM', 'TQF']) ? 'test_questions' : 'tos',
            'file_exists' => Storage::disk('public')->exists($exam->file_path)
        ]);
    }

    private function allowedCollegesByCampus(): array
    {
        return [
            "Caramoan" => ["College of Sustainable Communities and Ecosystems (CSCE)"],
            "Goa" => [
                "College of Arts and Humanities (CAH)",
                "College of Business and Management (CBM)",
                "College of Education (CED)",
                "College of Engineering and Computational Science (CEC)",
                "College of Sciences (COS)"
            ],
            "Lagonoy" => ["College of Public Safety and Community Health (CPSCH)"],
            "Sagnay" => ["College of Fisheries and Marine Science (CFMS)"],
            "Salogon" => ["College of Agribusiness and Community Development (CACD)"],
            "San Jose" => ["College of Hospitality and Tourism Management (CHTM)"],
            "Tinambac" => ["College of Environmental Science and Design (CESD)"],
        ];
    }
}