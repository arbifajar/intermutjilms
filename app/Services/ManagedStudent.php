<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ManagedStudent
{
    // Caller authorizes the school and wraps this operation in a transaction.
    public function save(array $data, int $role, ?User $existing = null): User
    {
        $user = $existing ?? new User();
        $user->forceFill(['access_id' => $role, 'name' => trim($data['firstname'].' '.($data['lastname'] ?? '')),
            'username' => $data['username']]);
        if (filled($data['password'] ?? null)) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();
        $profile = Profile::where('user_id', $user->id)->first() ?? new Profile();
        $profile->forceFill(['user_id' => $user->id, 'school_id' => $data['school_id'],
            'first_name' => $data['firstname'], 'last_name' => $data['lastname'] ?? '',
            'email' => $data['email'], 'contacts' => $data['contact'] ?? '', 'address' => $data['address'] ?? '',
            'gender' => $data['gender'] ?? 'mechanics', 'pin' => $data['pin'] ?? null])->save();
        return $user;
    }

    public function rules(?User $existing = null): array
    {
        return ['firstname' => 'required|string|max:255', 'lastname' => 'nullable|string|max:255',
            'username' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('users')->ignore($existing?->id)],
            'password' => $existing ? 'nullable|string|min:6|max:255' : 'required|string|min:6|max:255',
            'email' => 'required|email|max:255', 'school_id' => 'required|integer|exists:schools,id',
            'contact' => 'nullable|string|max:50', 'address' => 'nullable|string|max:1000',
            'gender' => 'nullable|in:male,female,mechanics', 'pin' => 'nullable|string|max:255'];
    }
}
