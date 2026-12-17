<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssesmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\PosttestController;
use App\Http\Controllers\PretestController;
use App\Http\Controllers\QuestionBankController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StudentAreaController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentResultController;
use App\Http\Controllers\StudentTestController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherScenarioController;
use App\Http\Controllers\TestController;
use App\Http\Requests\StoreScenarioRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        if (in_array((int) Auth::user()->access_id, [1, 2], true)) {
            return redirect('/dashboard'); // Admin DashboardController
        } elseif (Auth::user()->access_id == 3) { // Siswa
            return redirect('/student/dashboard'); // StudentDashboardController
        }
    }
    return view('auth.login');
});
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'process'])->middleware('throttle:10,1')->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('role:1,2')->name('dashboard');
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::prefix('master')->middleware('role:1,2')->group(function () {
        Route::prefix('school')->group(function () {
            Route::get('/{id}', [SchoolController::class, 'detail'])->name('master.school.detail');
            Route::get('/', [SchoolController::class, 'index'])->name('master.school.index');
            Route::delete('/delete/{id}', [SchoolController::class, 'delete'])->name('master.school.delete');
            Route::post('/add', [SchoolController::class, 'add'])->name('master.school.add');
        });
        Route::prefix('admin')->middleware('role:1')->group(function () {
            Route::get('/', [AdminController::class, 'index'])->name('master.admin.index');
            Route::delete('/delete/{id}', [AdminController::class, 'delete'])->name('master.admin.delete');
            Route::post('/add', [AdminController::class, 'add'])->name('master.admin.add');
        });
        Route::prefix('teacher')->middleware('role:1')->group(function () {
            Route::get('/', [TeacherController::class, 'index'])->name('master.techer.index');
            Route::delete('/delete/{id}', [TeacherController::class, 'delete'])->name('master.techer.delete');
            Route::post('/add', [TeacherController::class, 'add'])->name('master.techer.add');
        });
        Route::prefix('student')->group(function () {
            Route::get('/export', [StudentController::class, 'export'])->name('master.student.export');
            Route::get('/', [StudentController::class, 'index'])->name('master.student.index');
            Route::delete('/delete/{id}', [StudentController::class, 'delete'])->name('master.student.delete');
            Route::post('/add', [StudentController::class, 'add'])->name('master.student.add');
            Route::post('/import', [StudentController::class, 'import'])->name('master.student.import');
        });
        Route::prefix('avatar')->middleware('role:1')->group(function () {
            Route::get('/', [AvatarController::class, 'index'])->name('avatar.index');
            Route::get('/create', [AvatarController::class, 'create'])->name('avatar.create');
            Route::post('/voice-preview', [AvatarController::class, 'previewVoice'])->middleware('throttle:10,1')->name('avatar.voice-preview');
            Route::post('/store', [AvatarController::class, 'store'])->name('avatar.store');
            Route::get('/edit/{id}', [AvatarController::class, 'edit'])->name('avatar.edit');
            Route::put('/update/{id}', [AvatarController::class, 'update'])->name('avatar.update');
            Route::delete('/delete/{id}', [AvatarController::class, 'destroy'])->name('avatar.destroy');
        });
        Route::prefix('subject')->middleware('role:1')->group(function () {
            Route::get('/', [SubjectController::class, 'index'])->name('master.subject.index');
            Route::delete('/delete/{id}', [SubjectController::class, 'delete'])->name('master.subject.delete');
            Route::post('/add', [SubjectController::class, 'add'])->name('master.subject.add');
            Route::get('/{id}', [ModuleController::class, 'index'])->name('master.subject.detail');
        });
        Route::prefix('module')->middleware('role:1')->group(function () {
            Route::post('/add', [ModuleController::class, 'add'])->name('master.module.add');
            Route::get('/{id}', [ModuleController::class, 'detail'])->name('master.module.detail');
            Route::delete('/delete/{id}', [ModuleController::class, 'delete'])->name('master.module.delete');
        });
        Route::prefix('question-bank')->middleware('role:1')->group(function () {
            // List Questions: /master/question-bank/pretest/5
            Route::get('/{type}/{id}', [QuestionBankController::class, 'index']);
            
            // Form Add: /master/question-bank/pretest/5/add
            Route::get('/{type}/{parentId}/add', [QuestionBankController::class, 'form']);
            
            // Form Edit: /master/question-bank/pretest/5/edit/10
            Route::get('/{type}/{parentId}/edit/{questionId}', [QuestionBankController::class, 'form']);
            
            // Save Action
            Route::post('/save/{type}', [QuestionBankController::class, 'save']);
            
            // Delete Action
            Route::delete('/delete/{id}', [QuestionBankController::class, 'delete']);
        });
        Route::prefix('pretest')->middleware('role:1')->group(function () {
            Route::post('/add', [PretestController::class, 'add'])->name('master.pretest.add');
            Route::delete('/delete/{id}', [PretestController::class, 'delete'])->name('master.pretest.delete');
            Route::get('/{id}', [PretestController::class, 'index'])->name('master.pretest.index');
            Route::get('/question/add', [QuestionBankController::class, 'legacyForm'])->defaults('type', 'pretest')->name('master.pretest.question.add');
            Route::post('/question/add', [QuestionBankController::class, 'legacySave'])->defaults('type', 'pretest')->name('master.pretest.question.post');
            Route::get('/question/{id}', [QuestionBankController::class, 'legacyForm'])->defaults('type', 'pretest')->name('master.pretest.question.edit');
        });
        Route::prefix('posttest')->middleware('role:1')->group(function () {
            Route::post('/add', [PosttestController::class, 'add'])->name('master.posttest.add');
            Route::delete('/delete/{id}', [PosttestController::class, 'delete'])->name('master.posttest.delete');
            Route::get('/{id}', [PosttestController::class, 'index'])->name('master.posttest.index');
            Route::get('/question/add', [QuestionBankController::class, 'legacyForm'])->defaults('type', 'posttest')->name('master.posttest.question.add');
            Route::post('/question/add', [QuestionBankController::class, 'legacySave'])->defaults('type', 'posttest')->name('master.posttest.question.post');
            Route::get('/question/{id}', [QuestionBankController::class, 'legacyForm'])->defaults('type', 'posttest')->name('master.posttest.question.edit');
        });
        Route::prefix('exam')->middleware('role:1')->group(function () {
            Route::post('/add', [ExamController::class, 'add'])->name('master.exam.add');
            Route::delete('/delete/{id}', [ExamController::class, 'delete'])->name('master.exam.delete');
            Route::get('/{id}', [ExamController::class, 'index'])->name('master.exam.index');
            Route::get('/question/add', [QuestionBankController::class, 'legacyForm'])->defaults('type', 'exam')->name('master.exam.question.add');
            Route::post('/question/add', [QuestionBankController::class, 'legacySave'])->defaults('type', 'exam')->name('master.exam.question.post');
            Route::get('/question/{id}', [QuestionBankController::class, 'legacyForm'])->defaults('type', 'exam')->name('master.exam.question.edit');
        });
        Route::prefix('content')->middleware('role:1')->group(function () {
            Route::post('post', [ContentController::class, 'post'])->name('master.content.post');
        });
        Route::prefix('question')->middleware('role:1')->group(function () {
            Route::delete('/{id}/delete-image', [QuestionController::class, 'deleteImage']);
            Route::delete('/{id}/delete-audio', [QuestionController::class, 'deleteAudio']);
            Route::delete('/delete/{id}', [QuestionController::class, 'delete'])->name('master.delete.question');
        });
        Route::prefix('conversation')->middleware('role:1')->group(function () {
            Route::prefix('scenario')->group(function () {
                Route::get('/add/{id}', [TeacherScenarioController::class, 'create'])->name('conversation.scenario.create');
                Route::get('/edit/{id}', [TeacherScenarioController::class, 'edit'])->name('conversation.scenario.edit');
                Route::get('/{id}', [TeacherScenarioController::class, 'index'])->name('conversation.scenario.index');
                Route::delete('/delete/{id}', [TeacherScenarioController::class, 'destroy'])->name('conversation.scenario.destroy');
                Route::post('/store', [TeacherScenarioController::class, 'store'])->name('conversation.scenario.store');
                // Route::post('store', function (StoreScenarioRequest $request) {
                //    dd($request); 
                // });
                Route::put('/update/{id}', [TeacherScenarioController::class, 'update'])->name('conversation.scenario.update');
            });
        });
    });
    Route::prefix('enrollment')->middleware('role:1')->group(function () {
        Route::get('/', [EnrollmentController::class, 'index'])->name('enrollment.index');
        Route::post('/add', [EnrollmentController::class, 'add'])->name('enrollment.add');
        Route::delete('/delete/{id}', [EnrollmentController::class, 'delete'])->name('enrollment.delete');
        Route::get('/subject/{id}', [EnrollmentController::class, 'subject'])->name('enrollment.subject');
    });
    Route::prefix('assesment')->middleware('role:1,2')->group(function () {
        Route::post('/answer/{id}/grade', [AssesmentController::class, 'gradeAnswer'])->name('assessment.answer.grade');
        Route::post('/conversation/{id}/grade', [AssesmentController::class, 'gradeConversation'])->name('assessment.conversation.grade');
        Route::post('/conversation/{id}/retry', [AssesmentController::class, 'retryConversation'])->middleware('throttle:5,1')->name('assessment.conversation.retry');
        Route::get('/', [AssesmentController::class, 'index']);
        Route::get('/subject/{id}', [AssesmentController::class, 'subject']);
        
        // Route Baru untuk Scoreboard (Menggantikan /module/{id} dan /exam/{id} yang terpisah)
        Route::get('/scoreboard/{type}/{id}', [AssesmentController::class, 'scoreboard']);
        Route::get('/detail/{type}/{contextId}/{studentId}', [AssesmentController::class, 'studentDetail']);
        // 1. Download SERTIFIKAT FULL (Level Subject)
        // Parameter: subject_id dan student_id
        Route::get('/export/certificate/{subjectId}/{studentId}', [AssesmentController::class, 'exportSubjectCertificate']);

        // 2. Download REPORT CARD (Level Module)
        // Parameter: module_id dan student_id
        Route::get('/export/module-report/{moduleId}/{studentId}', [AssesmentController::class, 'exportModuleReport']);

        // 3. Download ANALISIS BUTIR SOAL (Excel) - Level Module/Exam
        Route::get('/export/analysis/{type}/{contextId}', [AssesmentController::class, 'exportItemAnalysis']);
    });
    Route::prefix('student')->middleware('role:3')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
        Route::get('/subject', [StudentAreaController::class, 'subject'])->name('student.subject');
        Route::get('/module/{id}/{step?}', [StudentAreaController::class, 'module'])->name('module.step')
        ->where('step', 'pre|content|post');
        Route::post('/module/{id}/complete-content', [StudentAreaController::class, 'completeContent'])->name('module.complete-content');
        // Route::post('/module/pretest/{id}', [StudentController::class, 'pretest'])->name('module.pretest');
        // Route::post('/module/posttest/{id}', [StudentController::class, 'posttest'])->name('module.posttest');
        Route::get('/result', [StudentResultController::class, 'index'])->name('student.result.index');
        Route::get('/report/{id}', [StudentResultController::class, 'report'])->name('student.report.download');
        Route::get('/certificate', [StudentResultController::class, 'certificate'])->name('student.certificate.index');
        Route::get('/download/{id}', [StudentResultController::class, 'download'])->name('student.certificate.download');
        // Route::get('/exam/{id}', [StudentController::class, 'exam'])->name('student.exam');
        // Route::post('/exam/post', [StudentController::class, 'PostExam'])->name('student.exam.post');

        
        // Route untuk mengambil Halaman Ujian (CBT View)
        // {type} bisa berupa: 'pretest', 'posttest', 'exam'
        // {id} adalah ID dari Pretest/Posttest/Exam tersebut
        Route::get('/exam/{id}', [StudentTestController::class, 'startTestDirectExam'])->name('student.exam'); 
        Route::get('/test/start/{type}/{id}', [StudentTestController::class, 'startTest'])->name('student.test.start');
        // Route untuk submit jawaban per soal (AJAX/Form Post)
        Route::post('/test/save-answer', [StudentTestController::class, 'saveAnswer'])->name('student.test.save');
        // Route untuk menyelesaikan ujian
        Route::post('/test/finish', [StudentTestController::class, 'finishTest'])->name('student.test.finish');
    });
    Route::prefix('conversation')->name('conversation.')->middleware('role:3')->group(function () {
    
        // 1. Menampilkan Halaman Chat (HTML)
        // URL: /conversation/room/{scenarioId}
        Route::get('/room/{scenarioId}', [ConversationController::class, 'show'])
            ->name('room');
    
        // 2. Memulai Sesi Baru (AJAX) - Ini yang dicari oleh error Anda
        // URL: /conversation/start/{scenarioId}
        Route::post('/start/{scenarioId}', [ConversationController::class, 'startSession'])
            ->middleware('throttle:15,1')->name('start');
    
        // 3. Mengirim Pesan (AJAX)
        // URL: /conversation/send/{sessionId}
        Route::post('/send/{sessionId}', [ConversationController::class, 'sendChat'])
            ->middleware('throttle:20,1')->name('send');
    });
});
