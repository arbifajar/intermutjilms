<?php

namespace Database\Seeders;

use App\Models\{Access, School, User, Profile, Subject, Enrollment, Module, Content, Video, Conversation, Question, Exam, Pretest, Posttest, UserExam, Answer, UserModul};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\ConversationScenario;
use App\Models\Avatar;

class DataDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akses & Sekolah
        Access::insert([["name" => "Admin"], ["name" => "Guru"], ["name" => "Siswa"]]);
        $school = School::create(['name' => 'International Language School', 'address' => 'London St.', 'phone' => '12345', 'email' => 'info@school.com']);
        // 4. Masukkan Data Avatar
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
        // 2. Users (1 Admin, 1 Guru, 2 Siswa)
        $admin = User::create(['access_id' => 1, 'name' => 'Admin', 'username' => 'admin', 'password' => Hash::make('123')]);
        
        // --- Bagian Guru ---
        $guru = User::create(['access_id' => 2, 'name' => 'Mr. Teacher', 'username' => 'guru', 'password' => Hash::make('123')]);
        Profile::create([
            'user_id'    => $guru->id,
            'first_name' => 'Mr.',
            'last_name'  => 'Teacher',
            'email'      => 'guru@demo.com',
            'contacts'   => '08123456789', // Baru
            'address'    => 'London Street No. 1', // Baru
            'gender'     => 'male',
            'pin'        => '123456',
            'school_id'  => $school->id
        ]);

        // --- Bagian Siswa 1 ---
        $siswa1 = User::create(['access_id' => 3, 'name' => 'Siswa Satu', 'username' => 'siswa1', 'password' => Hash::make('123')]);
        Profile::create([
            'user_id'    => $siswa1->id,
            'first_name' => 'Siswa',
            'last_name'  => 'Satu',
            'email'      => 's1@demo.com',
            'contacts'   => '08111111111', // Baru
            'address'    => 'London Street No. 2', // Baru
            'gender'     => 'male',
            'pin'        => '111111',
            'school_id'  => $school->id
        ]);

        // --- Bagian Siswa 2 ---
        $siswa2 = User::create(['access_id' => 3, 'name' => 'Siswa Dua', 'username' => 'siswa2', 'password' => Hash::make('123')]);
        Profile::create([
            'user_id'    => $siswa2->id,
            'first_name' => 'Siswa',
            'last_name'  => 'Dua',
            'email'      => 's2@demo.com',
            'contacts'   => '08222222222', // Baru
            'address'    => 'London Street No. 3', // Baru
            'gender'     => 'female',
            'pin'        => '222222',
            'school_id'  => $school->id
        ]);

        // 3. Subject & Enrollment
        $subject = Subject::create(['name' => 'English for Travelers', 'description' => 'Master English for your trip to London']);
        Enrollment::create(['school_id' => $school->id, 'subject_id' => $subject->id]);

        // 4. Modul (3 Jenis) - Sesuaikan dengan migrasi baru
        $modulData = [
            [
                'title' => 'Travel Guide to London', 
                'description' => 'Learn essential travel vocabulary for London.', 
                'type' => '1', // String untuk enum '1'
                'text' => 'London is the capital of England...'
            ],
            [
                'title' => 'London City Tour Video', 
                'description' => 'Visual tour of London landmarks.', 
                'type' => '2', // String untuk enum '2'
                'link' => 'https://www.youtube.com/watch?v=iwdCKxz9s7w'
            ],
            [
                'title' => 'Conversation in London', 
                'description' => 'Practice speaking with locals.', 
                'type' => '3', // String untuk enum '3'
                'chat' => 'Tourist: How to get to Big Ben? Local: Take the bus number 14.'
            ]
        ];

        foreach ($modulData as $index => $m) {
            // Membuat modul sesuai migrasi (ada kolom description)
            $module = Module::create([
                'title'       => $m['title'],
                'description' => $m['description'],
                'subjects_id' => $subject->id,
                'order_id'    => $index + 1,
                'content'     => $m['type'] // Field enum [1,2,3]
            ]);
            
            // Simpan konten sesuai tipe
            if ($m['type'] == '1') {
                Content::create(['title' => 'Reading Text', 'description' => $m['description'], 'modules_id' => $module->id, 'text' => $m['text']]);
            }
            if ($m['type'] == '2') {
                Video::create(['title' => 'Watch Video', 'description' => $m['description'], 'modules_id' => $module->id, 'link' => $m['link']]);
            }
            if ($m['type'] == '3') {
                // Jika Anda menggunakan ConversationScenario yang baru, gunakan ini:
                ConversationScenario::create([
                    'module_id'             => $module->id,
                    'avatar_id'             => 1,
                    'title'                 => 'Chat with Local',
                    'situation_description' => $m['description'],
                    'max_turn'              => 5,
                    'bot_role'              => 'Local Citizen',
                    'user_role'             => 'Tourist',
                    'learning_goal'         => 'Ask for directions',
                    'initial_message'       => 'Hello! Are you lost?',
                    'difficulty_level'      => 'beginner',
                ]);
            }

            // Pretest & Posttest untuk tiap modul (tetap sama)
            foreach (['Pretest', 'Posttest'] as $testType) {
                $test = ($testType == 'Pretest') ? Pretest::create(['title' => 'Pretest '.$module->title, 'module_id' => $module->id]) : Posttest::create(['title' => 'Posttest '.$module->title, 'module_id' => $module->id]);
                $q = Question::create([
                    'number' => 1, 
                    'type' => 1, 
                    ($testType == 'Pretest' ? 'pretest_id' : 'posttest_id') => $test->id, 
                    'question' => 'What is the capital of England?', 
                    'option_a' => 'London', 
                    'option_b' => 'Paris', 
                    'point_a' => 100
                ]);
                
                // Siswa 1 mengerjakan
                Answer::create(['questions_id' => $q->id, 'user_id' => $siswa1->id, 'user_answers' => 'a', 'user_points' => 100]);
                UserExam::create(['user_id' => $siswa1->id, ($testType == 'Pretest' ? 'pretest_id' : 'posttest_id') => $test->id, 'date' => now()]);
            }
        }

        // 5. Exam Utama Subject
        $exam = Exam::create(['title' => 'Final Exam London', 'subject_id' => $subject->id, 'start_at' => now(), 'end_at' => now()->addDays(7)]);
        $qFinal = Question::create(['number' => 1, 'type' => 1, 'exam_id' => $exam->id, 'question' => 'Is London beautiful?', 'option_a' => 'Yes', 'option_b' => 'No', 'point_a' => 100]);
        Answer::create(['questions_id' => $qFinal->id, 'user_id' => $siswa1->id, 'user_answers' => 'a', 'user_points' => 100]);
        UserExam::create(['user_id' => $siswa1->id, 'exam_id' => $exam->id, 'date' => now()]);

        // 5. Cetak Kredensial untuk Presentasi
        $this->command->info('--------------------------------------------');
        $this->command->info('DATA DEMO BERHASIL DIBUAT!');
        $this->command->info('Admin: admin   | Pass: 123');
        $this->command->info('Guru : guru    | Pass: 123');
        $this->command->info('Siswa 1: siswa1 | Pass: 123');
        $this->command->info('Siswa 2: siswa2 | Pass: 123');
        $this->command->info('--------------------------------------------');
    }
}