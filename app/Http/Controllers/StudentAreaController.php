<?php

namespace App\Http\Controllers;

use App\Models\ConversationResponse;
use App\Models\ConversationScenario;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserModul;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Faker\Factory as Faker;

class StudentAreaController extends Controller
{
    // =========================================================================
    // BAGIAN 2: STUDENT AREA (LMS)
    // (Subject List, Module Lobby, Conversation)
    // =========================================================================

    function subject() {
        $user = User::find(Auth::user()->id);

        // 1. Ambil ID modul & exam yang sudah dikerjakan user
        $completedModuleIds = $user->completed_modules()->pluck('modules.id')->toArray();
        $completedExamIds = $user->completed_exams()->pluck('exams.id')->toArray();

        // 2. Ambil semua Subject beserta Modules dan Exam-nya
        $subjects = Subject::with(['modules', 'exam'])
            ->whereIn('id', Enrollment::where('school_id', Auth::user()->profile->school_id)
            ->select('subject_id')->get('subject_id')->toArray())
            ->get();

        // 3. Modifikasi collection untuk menyuntikkan status logika
        $subjects->transform(function ($subject) use ($completedModuleIds, $completedExamIds) {
            
            $totalModules = $subject->modules->count();
            $completedCount = 0;
            $isPreviousModuleCompleted = true;

            foreach ($subject->modules as $module) {
                $isCompleted = in_array($module->id, $completedModuleIds);

                if ($isCompleted) {
                    $module->status = 'completed';
                    $module->status_label = 'Done';
                    $module->status_color = 'success';
                    $module->is_accessible = true;
                    $completedCount++;
                } elseif ($isPreviousModuleCompleted) {
                    $module->status = 'active'; 
                    $module->status_label = 'Available';
                    $module->status_color = 'warning';
                    $module->is_accessible = true;
                    $isPreviousModuleCompleted = false;
                } else {
                    $module->status = 'locked';
                    $module->status_label = 'Locked';
                    $module->status_color = 'secondary';
                    $module->is_accessible = false;
                }
            }

            // Cek status Exam
            $allModulesCompleted = ($completedCount === $totalModules && $totalModules > 0);
            
            if ($subject->exam) {
                $isExamCompleted = in_array($subject->exam->id, $completedExamIds);
                
                if ($isExamCompleted) {
                    $subject->exam->status_label = 'Finished';
                    $subject->exam->is_accessible = true;
                    $subject->exam->btn_class = 'btn-success';
                } elseif ($allModulesCompleted) {
                    $subject->exam->status_label = 'Ready to Start';
                    $subject->exam->is_accessible = true;
                    $subject->exam->btn_class = 'btn-primary';
                } else {
                    $subject->exam->status_label = 'Locked (Complete Modules First)';
                    $subject->exam->is_accessible = false;
                    $subject->exam->btn_class = 'btn-secondary disabled';
                }
            }

            $subject->progress_percent = $totalModules > 0 ? round(($completedCount / $totalModules) * 100) : 0;
            return $subject;
        });

        return view('student.subject', compact('subjects'));
    }

    function module($id, $step = 'pre') {
        // Catat kehadiran/akses modul
        $attendant = UserModul::firstOrCreate(
            ['user_id' => Auth::user()->id, 'module_id' => $id],
            ['date' => Carbon::now()->format('Y-m-d')]
        );

        $module = Module::find($id);
        $steps = ['pre','content','post'];
        $currentIndex = array_search($step, $steps);

        // Ambil skenario jika tipe modul conversation (type 3)
        if ($module->content == '3') {
            $scenario = ConversationScenario::with(['avatar'])->where('module_id', $module->id)->first();
        } else {
            $scenario = "";
        }

        return view('student.module', [
            'module' => $module,
            'step' => $step,
            'prevStep' => $currentIndex > 0 ? $steps[$currentIndex - 1] : 'pre',
            'nextStep' => $currentIndex < 2 ? $steps[$currentIndex + 1] : 'post',
            'scenario' => $scenario
        ]);
    }

    function PostConversation(Request $request) {
        $faker = Faker::create('id_ID');
        $response = new ConversationResponse();
        $response->user_id = $request->user_id;
        $response->conversation_id = $request->conversation_id;
        $response->text_response = $request->text_response;
        $response->response_result = $faker->paragraph;
        $response->save();

        return redirect()->back();
    }

    function DeleteConversation($id) {
        $response = ConversationResponse::find($id);
        if($response) {
            $response->delete();
        }
        return redirect()->back();
    }

    // Metode result() sepertinya belum lengkap, namun dibiarkan sesuai kode asli
    function result($id) {
        $subject = Subject::find($id);
        $modules = Module::where('subjects_id', $subject->id)->get();
    }
}
