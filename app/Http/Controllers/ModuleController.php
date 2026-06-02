<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Conversation;
use App\Models\Exam;
use App\Models\Module;
use App\Models\Posttest;
use App\Models\Pretest;
use App\Models\Subject;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index(Request $request, $id)
    {
        $subject = Subject::with(['exam', 'modules'])->findOrFail($id);

        // Auto-create Exam if not exists (Best Practice: Use Observer, but placed here for now)
        if (!$subject->exam) {
            $exam = new Exam();
            $exam->title = "Exam " . $subject->name;
            $exam->start_at = Carbon::now();
            $exam->end_at = Carbon::now()->addDays(1);
            $exam->subject_id = $subject->id;
            $exam->save();
            $subject->refresh(); // Refresh relationship
        }

        $query = Module::where('subjects_id', $subject->id);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('description', 'LIKE', '%' . $request->search . '%');
            });
        }

        $modules = $query->orderBy('order_id', 'asc')->paginate(10);

        return view('master.modules', compact('modules', 'subject'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'order_id' => 'required|integer',
            'content' => 'required|in:1,2,3',
        ]);

        if ($request->has('id') && $request->id != "") {
            $module = Module::find($request->id);
            $message = "Module updated successfully.";
        } else {
            $module = new Module();
            $message = "New module created.";
        }

        $module->subjects_id = $request->subject_id;
        $module->order_id = $request->order_id;
        $module->title = $request->title;
        $module->description = $request->description;
        $module->content = $request->content;
        $module->save();

        // Initialize Content Type Entry if New
        $this->initializeContent($module);

        return redirect()->back()->with('message', $message);
    }

    private function initializeContent($module)
    {
        switch ($module->content) {
            case '1': // Threads
                Content::firstOrCreate(['modules_id' => $module->id, 'title' => $module->title, 'description' => $module->description], ['text' => '']);
                break;
            case '2': // Video
                Video::firstOrCreate(['modules_id' => $module->id, 'title' => $module->title, 'description' => $module->description], ['link' => '']);
                break;
        }
    }

    public function delete($id)
    {
        $module = Module::find($id);
        if ($module) {
            $module->delete();
            return redirect()->back()->with('message', 'Module deleted successfully.');
        }
        return redirect()->back()->with('error', 'Module not found.');
    }

    // Fungsi detail untuk view spesifik module (thread/video editor)
    public function detail($id)
    {
        $module = Module::findOrFail($id);
        $subject = $module->subject;
        $pretests = Pretest::where('module_id', $module->id)->get();
        $posttests = Posttest::where('module_id', $module->id)->get();
        
        $content = null;
        $type = "Untyped";

        switch ($module->content) {
            case '1':
                $type = "Threads";
                $content = Content::firstOrCreate(['modules_id' => $module->id]);
                break;
            case '2':
                $type = "Videos";
                $content = Video::firstOrCreate(['modules_id' => $module->id]);
                break;
        }

        return view('master.module_form', compact('module', 'pretests', 'posttests', 'content', 'type', 'subject'));
    }
}