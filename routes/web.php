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
use Illuminate\Support\Facades\Http;

Route::get('/test-gemini-models', function () {
    $apiKey = config('services.gemini.api_key') ?? env('GEMINI_API_KEY');
    
    // Meminta daftar model dari Google
    $response = Http::get("https://generativelanguage.googleapis.com/v1beta/models?key={$apiKey}");
    
    return response()->json($response->json());
});

Route::get('/debug-openai-env', function () {
    $key = config('openai.api_key') 
        ?? config('services.openai.api_key') 
        ?? env('OPENAI_API_KEY');

    return response()->json([
        'app_env' => config('app.env'),
        'app_debug' => config('app.debug'),
        'openai_key_exists' => !empty($key),
        'openai_key_prefix' => $key ? substr($key, 0, 12) : null,
        'openai_key_suffix' => $key ? substr($key, -6) : null,
        'openai_key_length' => $key ? strlen($key) : 0,
    ]);
});

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->access_id == 1) { // Admin
            return redirect('/dashboard'); // Admin DashboardController
        } elseif (Auth::user()->access_id == 3) { // Siswa
            return redirect('/student/dashboard'); // StudentDashboardController
        }
    }
    return view('auth.login');
});
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'process'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::prefix('master')->group(function () {
        Route::prefix('school')->group(function () {
            Route::get('/{id}', [SchoolController::class, 'detail'])->name('master.school.detail');
            Route::get('/', [SchoolController::class, 'index'])->name('master.school.index');
            Route::get('/delete/{id}', [SchoolController::class, 'delete'])->name('master.school.delete');
            Route::post('/add', [SchoolController::class, 'add'])->name('master.school.add');
        });
        Route::prefix('admin')->group(function () {
            Route::get('/', [AdminController::class, 'index'])->name('master.admin.index');
            Route::get('/delete/{id}', [AdminController::class, 'delete'])->name('master.admin.delete');
            Route::post('/add', [AdminController::class, 'add'])->name('master.admin.add');
        });
        Route::prefix('teacher')->group(function () {
            Route::get('/', [TeacherController::class, 'index'])->name('master.techer.index');
            Route::get('/delete/{id}', [TeacherController::class, 'delete'])->name('master.techer.delete');
            Route::post('/add', [TeacherController::class, 'add'])->name('master.techer.add');
        });
        Route::prefix('student')->group(function () {
            Route::get('/export', [StudentController::class, 'export'])->name('master.student.export');
            Route::get('/', [StudentController::class, 'index'])->name('master.student.index');
            Route::get('/delete/{id}', [StudentController::class, 'delete'])->name('master.student.delete');
            Route::post('/add', [StudentController::class, 'add'])->name('master.student.add');
            Route::post('/import', [StudentController::class, 'import'])->name('master.student.import');
        });
        Route::prefix('avatar')->group(function () {
            Route::get('/', [AvatarController::class, 'index'])->name('avatar.index');
            Route::get('/create', [AvatarController::class, 'create'])->name('avatar.create');
            Route::post('/store', [AvatarController::class, 'store'])->name('avatar.store');
            Route::get('/edit/{id}', [AvatarController::class, 'edit'])->name('avatar.edit');
            Route::put('/update/{id}', [AvatarController::class, 'update'])->name('avatar.update');
            Route::delete('/delete/{id}', [AvatarController::class, 'destroy'])->name('avatar.destroy');
        });
        Route::prefix('subject')->group(function () {
            Route::get('/', [SubjectController::class, 'index'])->name('master.subject.index');
            Route::get('/delete/{id}', [SubjectController::class, 'delete'])->name('master.subject.delete');
            Route::post('/add', [SubjectController::class, 'add'])->name('master.subject.add');
            Route::get('/{id}', [ModuleController::class, 'index'])->name('master.subject.detail');
        });
        Route::prefix('module')->group(function () {
            Route::post('/add', [ModuleController::class, 'add'])->name('master.module.add');
            Route::get('/{id}', [ModuleController::class, 'detail'])->name('master.module.detail');
            Route::get('/delete/{id}', [ModuleController::class, 'delete'])->name('master.module.delete');
        });
        Route::prefix('question-bank')->group(function () {
            // List Questions: /master/question-bank/pretest/5
            Route::get('/{type}/{id}', [QuestionBankController::class, 'index']);
            
            // Form Add: /master/question-bank/pretest/5/add
            Route::get('/{type}/{parentId}/add', [QuestionBankController::class, 'form']);
            
            // Form Edit: /master/question-bank/pretest/5/edit/10
            Route::get('/{type}/{parentId}/edit/{questionId}', [QuestionBankController::class, 'form']);
            
            // Save Action
            Route::post('/save/{type}', [QuestionBankController::class, 'save']);
            
            // Delete Action
            Route::get('/delete/{id}', [QuestionBankController::class, 'delete']);
        });
        Route::prefix('pretest')->group(function () {
            Route::post('/add', [PretestController::class, 'add'])->name('master.pretest.add');
            Route::get('/delete/{id}', [PretestController::class, 'delete'])->name('master.pretest.delete');
            Route::get('/{id}', [PretestController::class, 'index'])->name('master.pretest.index');
            Route::get('/question/add', [PretestController::class, 'addQuestionPretest'])->name('master.pretest.question.add');
            Route::post('/question/add', [PretestController::class, 'postQuestionPretest'])->name('master.pretest.question.post');
            Route::get('/question/{id}', [PretestController::class, 'editQuestionPretest'])->name('master.pretest.question.edit');
        });
        Route::prefix('posttest')->group(function () {
            Route::post('/add', [PosttestController::class, 'add'])->name('master.posttest.add');
            Route::get('/delete/{id}', [PosttestController::class, 'delete'])->name('master.posttest.delete');
            Route::get('/{id}', [PosttestController::class, 'index'])->name('master.posttest.index');
            Route::get('/question/add', [PosttestController::class, 'addQuestionPosttest'])->name('master.posttest.question.add');
            Route::post('/question/add', [PosttestController::class, 'postQuestionPosttest'])->name('master.posttest.question.post');
            Route::get('/question/{id}', [PosttestController::class, 'editQuestionPosttest'])->name('master.posttest.question.edit');
        });
        Route::prefix('exam')->group(function () {
            Route::post('/add', [ExamController::class, 'add'])->name('master.exam.add');
            Route::get('/delete/{id}', [ExamController::class, 'delete'])->name('master.exam.delete');
            Route::get('/{id}', [ExamController::class, 'index'])->name('master.exam.index');
            Route::get('/question/add', [ExamController::class, 'addQuestionExam'])->name('master.exam.question.add');
            Route::post('/question/add', [ExamController::class, 'postQuestionExam'])->name('master.exam.question.post');
            Route::get('/question/{id}', [ExamController::class, 'editQuestionExam'])->name('master.exam.question.edit');
        });
        Route::prefix('content')->group(function () {
            Route::post('post', [ContentController::class, 'post'])->name('master.content.post');
        });
        Route::prefix('question')->group(function () {
            Route::delete('/{id}/delete-image', [QuestionController::class, 'deleteImage']);
            Route::delete('/{id}/delete-audio', [QuestionController::class, 'deleteAudio']);
            Route::get('/delete/{id}', [QuestionController::class, 'delete'])->name('master.delete.question');
        });
        Route::prefix('conversation')->group(function () {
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
    Route::prefix('enrollment')->group(function () {
        Route::get('/', [EnrollmentController::class, 'index'])->name('enrollment.index');
        Route::post('/add', [EnrollmentController::class, 'add'])->name('enrollment.add');
        Route::get('/delete/{id}', [EnrollmentController::class, 'delete'])->name('enrollment.delete');
        Route::get('/subject/{id}', [EnrollmentController::class, 'subject'])->name('enrollment.subject');
    });
    Route::prefix('assesment')->group(function () {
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
    Route::prefix('student')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
        Route::get('/subject', [StudentAreaController::class, 'subject'])->name('student.subject');
        Route::get('/module/{id}/{step?}', [StudentAreaController::class, 'module'])->name('module.step')
        ->where('step', 'pre|content|post');
        // Route::post('/module/pretest/{id}', [StudentController::class, 'pretest'])->name('module.pretest');
        // Route::post('/module/posttest/{id}', [StudentController::class, 'posttest'])->name('module.posttest');
        Route::post('/conversation/post', [StudentController::class, 'PostConversation'])->name('conversation.post');
        Route::get('/conversation/delete/{id}', [StudentController::class, 'DeleteConversation'])->name('conversation.delete');
        Route::get('/result', [StudentResultController::class, 'index'])->name('student.result.index');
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
    Route::prefix('conversation')->name('conversation.')->group(function () {
    
        // 1. Menampilkan Halaman Chat (HTML)
        // URL: /conversation/room/{scenarioId}
        Route::get('/room/{scenarioId}', [ConversationController::class, 'show'])
            ->name('room');
    
        // 2. Memulai Sesi Baru (AJAX) - Ini yang dicari oleh error Anda
        // URL: /conversation/start/{scenarioId}
        Route::post('/start/{scenarioId}', [ConversationController::class, 'startSession'])
            ->name('start');
    
        // 3. Mengirim Pesan (AJAX)
        // URL: /conversation/send/{sessionId}
        Route::post('/send/{sessionId}', [ConversationController::class, 'sendChat'])
            ->name('send');
    });
});