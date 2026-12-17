<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreScenarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) $this->user()?->access_id === 1;
    }

    public function rules(): array
    {
        return [
            'module_id' => ['required', 'integer', Rule::exists('modules', 'id')->where('content', '3')->whereNull('deleted_at')],
            'avatar_id' => ['required', 'integer', Rule::exists('avatars', 'id')->whereNull('deleted_at')],
            'title' => 'required|string|max:255',
            'situation_description' => 'required|string|min:10|max:1500',
            'tts_speed_override' => 'nullable|numeric|min:0.7|max:1.3',
            'max_turn' => 'nullable|integer|min:1|max:50',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'ai_role' => 'required|string|max:100',
            'user_role' => 'required|string|max:100',
            'ai_goal' => 'required|string|min:5|max:1500',
            'initial_message' => 'required|string|max:1500',
            'topic_constraints' => 'nullable|string|max:1500',
        ];
    }
}
