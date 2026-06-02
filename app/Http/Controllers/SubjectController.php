<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request) 
    {
        $query = Subject::query();

        if ($request->filled('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('description', 'LIKE', '%' . $request->search . '%');
        }

        $subjects = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('master.subject', compact('subjects'));
    }

    public function add(Request $request) 
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($request->has('id') && $request->id != "") {
            $subject = Subject::find($request->id);
            $message = "Subject updated successfully.";
            $isNew = false;
        } else {
            $subject = new Subject();
            $message = "New subject added successfully.";
            $isNew = true;
        }

        $subject->name = $request->name;
        $subject->description = $request->description;
        $subject->save();

        // Automatic Exam Creation for New Subjects
        if ($isNew) {
            $exam = new Exam();
            $exam->title = "Final Exam: " . $subject->name;
            $exam->start_at = Carbon::now();
            $exam->end_at = Carbon::now()->addDays(7); // Default 1 week
            $exam->subject_id = $subject->id;
            $exam->save();
        }

        return redirect('/master/subject')->with('message', $message);
    }

    public function delete($id) 
    {
        $subject = Subject::find($id);
        if ($subject) {
            // Optional: Check if subject has modules/users before deleting
            $subject->delete();
            return redirect('/master/subject')->with('message', 'Subject deleted successfully.');
        }
        return redirect('/master/subject')->with('error', 'Subject not found.');
    }
}