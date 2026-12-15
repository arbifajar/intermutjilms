<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class SchoolAccess
{
    public function schoolId(User $actor): int
    {
        $schoolId = $actor->profile?->school_id;
        abort_unless($schoolId && School::whereKey($schoolId)->exists(), 403, 'Akun belum terhubung ke sekolah aktif.');
        return (int) $schoolId;
    }

    public function schools(User $actor): Builder
    {
        abort_unless(in_array((int) $actor->access_id, [1, 2], true), 403);
        return School::query()->when((int) $actor->access_id === 2, fn ($query) => $query->whereKey($this->schoolId($actor)));
    }

    public function students(User $actor): Builder
    {
        abort_unless(in_array((int) $actor->access_id, [1, 2], true), 403);
        return User::where('access_id', 3)->when((int) $actor->access_id === 2,
            fn ($query) => $query->whereHas('profile', fn ($profile) => $profile->where('school_id', $this->schoolId($actor))));
    }

    public function subjects(User $actor): Builder
    {
        abort_unless(in_array((int) $actor->access_id, [1, 2], true), 403);
        return Subject::query()->when((int) $actor->access_id === 2,
            fn ($query) => $query->whereHas('enrollments', fn ($enrollment) => $enrollment->where('school_id', $this->schoolId($actor))));
    }

    public function authorizeSchool(User $actor, int $schoolId): School
    {
        return $this->schools($actor)->findOrFail($schoolId);
    }

    public function authorizeStudent(User $actor, int $studentId, ?int $subjectId = null): User
    {
        $student = $this->students($actor)->with('profile.school')->findOrFail($studentId);
        if ($subjectId !== null) {
            $this->subjects($actor)->findOrFail($subjectId);
            abort_unless(Enrollment::where('subject_id', $subjectId)->where('school_id', $student->profile?->school_id)->exists(), 403);
        }
        return $student;
    }
}
