<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreScenarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Ubah ke true, karena otentikasi biasanya sudah dihandle middleware route
        return true; 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Validasi Module
            'module_id' => 'required|exists:modules,id',

            // Validasi Informasi Dasar
            'title' => 'required|string|max:255',
            'situation_description' => 'required|string|min:10', // Minimal 10 karakter agar deskriptif
            'max_turn' => 'nullable|integer|min:1|max:50', // Batasi max 50 agar tidak abuse
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',

            // Validasi Peran & Tujuan (PENTING)
            'ai_role' => 'required|string|max:100',    // e.g., Barista
            'user_role' => 'required|string|max:100',  // e.g., Customer
            'ai_goal' => 'required|string|min:5',      // e.g., Order coffee

            // Validasi Pesan & Instruksi
            'initial_message' => 'required|string',
            'topic_constraints' => 'nullable|string',
        ];
    }

    /**
     * Custom attributes for validator errors.
     * Translate database field names into Formal English labels.
     */
    public function attributes(): array
    {
        return [
            'module_id' => 'Module',
            'title' => 'Topic Title',
            'situation_description' => 'Situation Description',
            'max_turn' => 'Max Turns',
            'difficulty_level' => 'Difficulty Level',
            
            'ai_role' => 'AI Role (Bot)',
            'user_role' => 'User Role (Student)',
            'ai_goal' => 'Learning Goal',
            
            'initial_message' => 'Initial Message',
            'topic_constraints' => 'Topic Constraints',
        ];
    }

    /**
     * Custom message for validation in Formal English.
     */
    public function messages(): array
    {
        return [
            // Generic messages
            'required' => 'The :attribute field is required.',
            'string' => 'The :attribute must be a valid string.',
            'integer' => 'The :attribute must be a valid number.',
            'in' => 'The selected :attribute is invalid.',
            
            // Specific constraints
            'situation_description.min' => 'The Situation Description is too brief. Please provide at least 10 characters to establish a clear context.',
            
            'ai_goal.min' => 'The Learning Goal is insufficient. Please provide at least 5 characters (e.g., "Order coffee").',
            
            'max_turn.max' => 'The maximum conversation length cannot exceed 50 turns.',
            'max_turn.min' => 'The conversation must have at least 1 turn.',
            
            'module_id.exists' => 'The selected Module is invalid or does not exist.',
        ];
    }
}