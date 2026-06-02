<?php

namespace Database\Seeders;

use App\Models\Access;
use App\Models\Answer;
use App\Models\Content;
use App\Models\Conversation;
use App\Models\ConversationResponse;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\Module;
use App\Models\Posttest;
use App\Models\Pretest;
use App\Models\Profile;
use App\Models\Question;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserExam;
use App\Models\UserModul;
use App\Models\Video;
use Carbon\Carbon;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        Access::insert([
            ["name" => "Admin"],
            ["name" => "Guru"],
            ["name" => "Siswa"]
        ]);

        echo "akses dibuat !!" . PHP_EOL;

        DB::table('avatars')->insert([
            ['id' => 1, 'name' => 'Anggun', 'gender' => 'female', 'description' => 'a comfortable female friend to play with', 'path_idle' => 'avatars/50huuDj9jVU0erX6cXQYded1mV1L7RStt4ZcLnma.gif', 'path_talking' => 'avatars/NgKdPb7oQW2HmwKkKLb6abTjowDdlxYCOQymzEzX.gif', 'created_at' => '2025-12-29 01:26:53', 'updated_at' => '2026-06-01 11:20:22'],
            ['id' => 2, 'name' => 'Aura', 'gender' => 'female', 'description' => 'A good female teacher at school', 'path_idle' => 'avatars/HaILIDRhXZmbE8xl7Nk8sY9dLbFNR4ZKuYzMWMkM.gif', 'path_talking' => 'avatars/W0tiXS0q2aPFBgdPJsrLkC0kJ2Y2uiH4agXSH6o6.gif', 'created_at' => '2025-12-29 01:28:32', 'updated_at' => '2026-06-01 11:21:11'],
            ['id' => 3, 'name' => 'Bilvi', 'gender' => 'female', 'description' => 'Cheerful cosplay girl at comicon', 'path_idle' => 'avatars/BdetJzu5PpYckLs57CxBIBzKKsDXK36gq1kPyYKp.gif', 'path_talking' => 'avatars/CNcnMj5P0ePxVqtWfeDUZG9KcOzEdRbJISpncrxI.gif', 'created_at' => '2025-12-29 01:29:49', 'updated_at' => '2026-06-01 11:21:24'],
            ['id' => 4, 'name' => 'Dija S', 'gender' => 'male', 'description' => 'network technicians who are experts in their field', 'path_idle' => 'avatars/nKRLHREZqYOF6l4anAY1Uz0AEbsj0eI1L4WjOTe0.gif', 'path_talking' => 'avatars/vyWP2UrVxSA00ukVcVdkUEu5TdWBVTngM5bIHV1M.gif', 'created_at' => '2025-12-29 01:32:18', 'updated_at' => '2026-06-01 11:21:37'],
            ['id' => 5, 'name' => 'Getsu', 'gender' => 'male', 'description' => 'A doctor who has a lot of expertise in the medical field and is also responsible', 'path_idle' => 'avatars/Yk00RYp4Vsw64kGi18USrJ8gevCfSHl8uf7p1PeS.gif', 'path_talking' => 'avatars/9wh0BM0OxPUiFuvvklTu2yNGorfyGeN65xKgTaBU.gif', 'created_at' => '2025-12-29 01:33:52', 'updated_at' => '2026-06-01 11:21:52'],
            ['id' => 6, 'name' => 'Hana', 'gender' => 'female', 'description' => 'Profesional Barista at the coffee shop', 'path_idle' => 'avatars/KbkiuxYISuN8O7GXhnBgTRWoBzOSZwIBoNgiLRO4.gif', 'path_talking' => 'avatars/izSVXPTALHSMwTDCfmF87FIQP6F7Q1WhUlHbgJ4D.gif', 'created_at' => '2025-12-29 01:35:08', 'updated_at' => '2026-06-01 11:22:08'],
            ['id' => 7, 'name' => 'Nema', 'gender' => 'female', 'description' => 'A pleasant female deskmate', 'path_idle' => 'avatars/VHlJHvR2CjclafkPGfrtNOrFwo0QJfeO5wJ7jx8E.gif', 'path_talking' => 'avatars/KuSN5wfnUksvhCTSIIVDVojEythuxk2AtBU7Zn52.gif', 'created_at' => '2025-12-29 01:36:17', 'updated_at' => '2026-06-01 11:22:35'],
            ['id' => 8, 'name' => 'Wina', 'gender' => 'female', 'description' => 'A female employee who works hard at her job', 'path_idle' => 'avatars/3o96MrcGFcPEWKnePNeNVpcbve1ZeQQMbu7Eqt5I.gif', 'path_talking' => 'avatars/emtxFCEgfPKyGn8kZUaylU6ryMYpiVfg9po9LW1u.gif', 'created_at' => '2025-12-29 01:37:17', 'updated_at' => '2026-06-01 11:22:51'],
        ]);

        echo "avatar dibuat !!" . PHP_EOL;

        for ($i=1; $i <= 5; $i++) { 
            $firstName = $faker->firstName();
            $lastName = $faker->lastName();
            $fullNameWithoutTitle = $firstName . ' ' . $lastName;
            $user = new User;
            $user->access_id = 1;
            $user->name = $fullNameWithoutTitle;
            $user->username = "admin_" . $i;
            $user->password = Hash::make('123');
            $user->save();
        }

        echo "admin dibuat !!" . PHP_EOL;

        for ($o=1; $o <= 5; $o++) { 
            $sekolah = new School;
            $sekolah->name = "Sekolah " . $o;
            $sekolah->address = $faker->address;
            $sekolah->phone = $faker->phoneNumber;
            $sekolah->email = $faker->email;
            $sekolah->save();

            echo "sekolah " . $sekolah->name . " dibuat !!" . PHP_EOL;

            for ($p=1; $p <= 1; $p++) { 
                $firstName = $faker->firstName();
                $lastName = $faker->lastName();
                $fullNameWithoutTitle = $firstName . ' ' . $lastName;
                $user = new User;
                $user->access_id = 2;
                $user->name = $fullNameWithoutTitle;
                $user->username = "guru_" . $sekolah->id . "_" . $p;
                $user->password = Hash::make('123');
                $user->save();

                $profile = new Profile();
                $profile->first_name = $firstName;
                $profile->last_name = $lastName;
                $profile->email = $faker->email;
                $profile->contacts = $faker->phoneNumber;
                $profile->address = $faker->address;
                $profile->gender = $faker->randomElement(['male', 'female']);
                $profile->PIN = $faker->randomNumber(6);
                $profile->user_id = $user->id;
                $profile->school_id = $sekolah->id;
                $profile->save();

                echo "guru " . $user->name . " dari sekolah " . $sekolah->name . " dibuat !!" . PHP_EOL;
            }

            for ($q=1; $q <= 5; $q++) { 
                $firstName = $faker->firstName();
                $lastName = $faker->lastName();
                $fullNameWithoutTitle = $firstName . ' ' . $lastName;
                $user = new User;
                $user->access_id = 3;
                $user->name = $fullNameWithoutTitle;
                $user->username = "siswa_" . $sekolah->id . "_" . $q;
                $user->password = Hash::make('123');
                $user->save();

                $profile = new Profile();
                $profile->first_name = $firstName;
                $profile->last_name = $lastName;
                $profile->email = $faker->email;
                $profile->contacts = $faker->phoneNumber;
                $profile->address = $faker->address;
                $profile->gender = $faker->randomElement(['male', 'female']);
                $profile->PIN = $faker->randomNumber(6);
                $profile->user_id = $user->id;
                $profile->school_id = $sekolah->id;
                $profile->save();

                echo "siswa " . $user->name . " dari sekolah " . $sekolah->name . " dibuat !!" . PHP_EOL;
            }
        }

        for ($j=1; $j <= 5; $j++) { 
            $subject = new Subject();
            $subject->name = "Subjek " . $j;
            $subject->description = $faker->sentence;
            $subject->save();

            foreach (School::all() as $school) {
                $enrollment = new Enrollment();
                $enrollment->school_id = $school->id;
                $enrollment->subject_id = $subject->id;
                $enrollment->save();
            }

            echo "subjek " . $subject->name . " dibuat !!" . PHP_EOL;

            $exam = new Exam();
            $exam->title = "Exam " . $subject->name;
            $exam->start_at = Carbon::now()->format("Y-m-d H:i:s");
            $exam->end_at = Carbon::now()->addHours(rand(3,6))->format("Y-m-d H:i:s");
            $exam->subject_id = $subject->id;
            $exam->save();

            for ($k=1; $k <= 5; $k++) { 
                $random_type = rand(1, 2);
                    $question = new Question();
                    $question->number = $i;
                    $question->type = $random_type;
                    $question->exam_id = $exam->id;
                    $question->question = $faker->paragraph;
                    if ($random_type == 1) {
                        $question->option_a = $faker->sentence;
                        $question->option_b = $faker->sentence;
                        $question->option_c = $faker->sentence;
                        $question->option_d = $faker->sentence;
                        $question->option_e = $faker->sentence;
                        $question->point_a = $faker->numberBetween(1, 10);
                        $question->point_b = $faker->numberBetween(1, 10);
                        $question->point_c = $faker->numberBetween(1, 10);
                        $question->point_d = $faker->numberBetween(1, 10);
                        $question->point_e = $faker->numberBetween(1, 10);
                    } elseif ($random_type == 2) {
                        $question->keywords = $faker->sentence;
                        $question->point_essay = $faker->numberBetween(1,100);
                    }
                    $question->save();

                echo "question " . $question->question . " dibuat !!" . PHP_EOL;

                foreach (User::where('access_id', 3)->get() as $siswa) {
                    $user_exam = new UserExam();
                    $user_exam->user_id = $siswa->id;
                    $user_exam->exam_id = $exam->id;
                    $user_exam->date = Carbon::now()->subHour($siswa->id)->format('Y-m-d');
                    $user_exam->save();

                    $curent_answer = $faker->randomElement(['a', 'b', 'c', 'd', 'e']);

                    switch ($curent_answer) {
                        case 'a':
                            $answer_points = $question->point_a;
                            break;
                        case 'b':
                            $answer_points = $question->point_b;
                            break;
                        case 'c':
                            $answer_points = $question->point_c;
                            break;
                        case 'd':
                            $answer_points = $question->point_d;
                            break;
                        case 'e':
                            $answer_points = $question->point_e;
                            break;
                        default:
                            $answer_points = 0;
                            break;
                    }

                    $answer = new Answer();
                    $answer->questions_id = $question->id;
                    $answer->user_id = $siswa->id;
                    $answer->user_answers = $curent_answer;
                    $answer->user_points = $answer_points;
                    $answer->save();

                    echo "answer " . $answer->user_answers . " dibuat !!" . PHP_EOL;
                }
            }
            
            for ($l=1; $l <= 5; $l++) { 
                $module = new Module;
                $module->title = "Modul " . $l;
                $module->description = $faker->sentence;
                $module->subjects_id = $subject->id;
                $module->order_id = $l;
                $module->content = $faker->randomElement([1,2]);
                $module->save();

                echo "modul " . $module->name . " dibuat !!" . PHP_EOL;

                switch ($module->content) {
                    case 1:
                        $content = new Content();
                        $content->title = "Content " . $subject->name . " " . $module->name . " " . $i;
                        $content->description = $faker->sentence;
                        $content->modules_id = $module->id;
                        $content->text = $faker->paragraph;
                        $content->save();

                        echo "content " . $content->title . " dibuat !!" . PHP_EOL;
                        break;

                    case 2:
                        $content = new Video();
                        $content->title = "Content " . $subject->name . " " . $module->name . " " . $i;
                        $content->description = $faker->sentence;
                        $content->modules_id = $module->id;
                        $content->link = "https://www.youtube.com/watch?v=xFM6U9dxn90&list=RDxFM6U9dxn90&start_radio=1";
                        $content->save();

                        echo "video " . $content->title . " dibuat !!" . PHP_EOL;
                        break;

                    case 3:
                        $conversation = new Conversation();
                        $conversation->title = "Content " . $subject->name . " " . $module->name . " " . $i;
                        $conversation->description = $faker->sentence;
                        $conversation->modules_id = $module->id;
                        $conversation->conversation = $faker->paragraph;
                        $conversation->chat = $faker->paragraph;
                        $conversation->save();

                        echo "conversation " . $conversation->title . " dibuat !!" . PHP_EOL;

                        foreach (User::where('access_id', '3')->get() as $siswa) {
                            $conversation_response = new ConversationResponse();
                            $conversation_response->conversation_id = $conversation->id;
                            $conversation_response->user_id = $siswa->id;
                            $conversation_response->text_response = $faker->paragraph;
                            $conversation_response->response_result = $faker->paragraph;
                            $conversation_response->save();

                            echo "conversation_response " . $conversation_response->response . " dibuat !!" . PHP_EOL;
                        }
                        break;
                }

                $pretest = new Pretest;
                $pretest->title = "Pretest " . $subject->name . " " . $module->name . " " . $i;
                $pretest->module_id = $module->id;
                $pretest->save();

                echo "pretest " . $pretest->title . " dibuat !!" . PHP_EOL;

                for ($m=1; $m <= 5; $m++) { 
                    $random_type = rand(1, 2);
                    $question = new Question();
                    $question->number = $i;
                    $question->type = $random_type;
                    $question->pretest_id = $pretest->id;
                    $question->question = $faker->paragraph;
                    if ($random_type == 1) {
                        $question->option_a = $faker->sentence;
                        $question->option_b = $faker->sentence;
                        $question->option_c = $faker->sentence;
                        $question->option_d = $faker->sentence;
                        $question->option_e = $faker->sentence;
                        $question->point_a = $faker->numberBetween(1, 10);
                        $question->point_b = $faker->numberBetween(1, 10);
                        $question->point_c = $faker->numberBetween(1, 10);
                        $question->point_d = $faker->numberBetween(1, 10);
                        $question->point_e = $faker->numberBetween(1, 10);
                    } elseif ($random_type == 2) {
                        $question->keywords = $faker->sentence;
                        $question->point_essay = $faker->numberBetween(1,100);
                    }
                    $question->save();

                    echo "question " . $question->question . " dibuat !!" . PHP_EOL;

                    foreach (User::where('access_id', 3)->get() as $siswa) {
                        $user_exam = new UserExam();
                        $user_exam->user_id = $siswa->id;
                        $user_exam->pretest_id = $pretest->id;
                        $user_exam->date = Carbon::now()->subHour($siswa->id)->format('Y-m-d');
                        $user_exam->save();

                        $curent_answer = $faker->randomElement(['a', 'b', 'c', 'd', 'e']);

                        switch ($curent_answer) {
                            case 'a':
                                $answer_points = $question->point_a;
                                break;
                            case 'b':
                                $answer_points = $question->point_b;
                                break;
                            case 'c':
                                $answer_points = $question->point_c;
                                break;
                            case 'd':
                                $answer_points = $question->point_d;
                                break;
                            case 'e':
                                $answer_points = $question->point_e;
                                break;
                            default:
                                $answer_points = 0;
                                break;
                        }

                        $answer = new Answer();
                        $answer->questions_id = $question->id;
                        $answer->user_id = $siswa->id;
                        $answer->user_answers = $curent_answer;
                        $answer->user_points = $answer_points;
                        $answer->save();

                        echo "answer " . $answer->user_answers . " dibuat !!" . PHP_EOL;
                    }
                }

                $posttest = new Posttest();
                $posttest->title = "Posttest " . $subject->name . " " . $module->name . " " . $i;
                $posttest->module_id = $module->id;
                $posttest->save();

                echo "posttest " . $posttest->title . " dibuat !!" . PHP_EOL;
                for ($i=1; $i <= 5; $i++) { 
                    $random_type = rand(1, 2);
                    $question = new Question();
                    $question->number = $i;
                    $question->type = $random_type;
                    $question->posttest_id = $posttest->id;
                    $question->question = $faker->paragraph;
                    if ($random_type == 1) {
                        $question->option_a = $faker->sentence;
                        $question->option_b = $faker->sentence;
                        $question->option_c = $faker->sentence;
                        $question->option_d = $faker->sentence;
                        $question->option_e = $faker->sentence;
                        $question->point_a = $faker->numberBetween(1, 10);
                        $question->point_b = $faker->numberBetween(1, 10);
                        $question->point_c = $faker->numberBetween(1, 10);
                        $question->point_d = $faker->numberBetween(1, 10);
                        $question->point_e = $faker->numberBetween(1, 10);
                    } elseif ($random_type == 2) {
                        $question->keywords = $faker->sentence;
                        $question->point_essay = $faker->numberBetween(1,100);
                    }
                    $question->save();

                    echo "question " . $question->question . " dibuat !!" . PHP_EOL;

                    foreach (User::where('access_id', 3)->get() as $siswa) {
                        $pitty = rand(0, 90);
                        if ($pitty > 75) {
                            $user_exam = new UserExam();
                            $user_exam->user_id = $siswa->id;
                            $user_exam->posttest_id = $posttest->id;
                            $user_exam->date = Carbon::now()->subHour($siswa->id)->format('Y-m-d');
                            $user_exam->save();

                            $user_module = new UserModul();
                            $user_module->user_id = $siswa->id;
                            $user_module->module_id = $module->id;
                            $user_module->date = Carbon::now()->subHour($siswa->id)->format('Y-m-d');
                            $user_module->save();

                            $curent_answer = $faker->randomElement(['a', 'b', 'c', 'd', 'e']);

                            switch ($curent_answer) {
                                case 'a':
                                    $answer_points = $question->point_a;
                                    break;
                                case 'b':
                                    $answer_points = $question->point_b;
                                    break;
                                case 'c':
                                    $answer_points = $question->point_c;
                                    break;
                                case 'd':
                                    $answer_points = $question->point_d;
                                    break;
                                case 'e':
                                    $answer_points = $question->point_e;
                                    break;
                                default:
                                    $answer_points = 0;
                                    break;
                            }

                            $answer = new Answer();
                            $answer->questions_id = $question->id;
                            $answer->user_id = $siswa->id;
                            $answer->user_answers = $curent_answer;
                            $answer->user_points = $answer_points;
                            $answer->save();

                            echo "answer " . $answer->user_answers . " dibuat !!" . PHP_EOL;
                        
                        }
                    }
                }
            }
        }
    }
}
