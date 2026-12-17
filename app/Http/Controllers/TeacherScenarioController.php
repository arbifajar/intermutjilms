<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreScenarioRequest;
use App\Http\Requests\UpdateScenarioRequest;
use App\Models\Avatar;
use App\Models\ConversationScenario;
use App\Models\Module;
use Illuminate\Http\Request;

class TeacherScenarioController extends Controller
{
    // Menampilkan daftar skenario
    public function index($id)
    {
        $module = Module::find($id);
        $scenarios = ConversationScenario::where('module_id', $id)
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
                        
        return view('conversation.scenarios.index', compact('scenarios', 'module'));
    }

    // Menampilkan Form Pembuatan
    public function create($id)
    {
        $module = Module::find($id);
        $avatars = Avatar::all(); // Kirim data avatar ke view
        // dd($module);
        return view('conversation.scenarios.create', compact('module', 'avatars'));
    }

    // Method store
    public function store(StoreScenarioRequest $request)
    {
        $module = Module::where('content', '3')->findOrFail($request->module_id);
        if (ConversationScenario::where('module_id', $module->id)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages(['module_id' => 'Modul ini sudah memiliki konfigurasi percakapan. Edit konfigurasi yang ada.']);
        }
        ConversationScenario::create([
            'module_id' => $request->module_id,
            'title' => $request->title,
            'situation_description' => $request->situation_description,
            'max_turn' => $request->max_turn ?? 10,
            
            'bot_role' => $request->ai_role,      // ex: Barista
            'avatar_id' => $request->avatar_id,
            'tts_speed_override' => $request->input('tts_speed_override'),
            
            // BERUBAH DI SINI: Ambil dari input form
            'user_role' => $request->user_role,   // ex: Customer
            
            'learning_goal' => $request->ai_goal,
            'custom_instruction' => $request->topic_constraints,
            'initial_message' => $request->initial_message,
            'difficulty_level' => $request->difficulty_level,
        ]);

        return redirect('/master/conversation/scenario/' . $request->module_id)
            ->with('success', 'Scenario Created!');
    }

    // Menampilkan Form Edit
    public function edit($id)
    {
        $scenario = ConversationScenario::findOrFail($id);
        $module = Module::find($scenario->module_id);
        $avatars = Avatar::all(); // Kirim data avatar ke view

        return view('conversation.scenarios.edit', compact('scenario', 'module', 'avatars'));
    }

    // Memperbarui Data
    public function update(UpdateScenarioRequest $request, $id)
    {
        $scenario = ConversationScenario::where('module_id', $request->module_id)
                            ->findOrFail($id);

        $scenario->update([
            'avatar_id' => $request->avatar_id,
            'tts_speed_override' => $request->input('tts_speed_override'),
            'title' => $request->title,
            'situation_description' => $request->situation_description,
            'max_turn' => $request->max_turn ?? 10,
            // Update Data Mentah
            'bot_role' => $request->ai_role,
            // UPDATE INI JUGA
            'user_role' => $request->user_role, 
            
            'learning_goal' => $request->ai_goal,
            'custom_instruction' => $request->topic_constraints,
            
            'initial_message' => $request->initial_message,
            'difficulty_level' => $request->difficulty_level,
        ]);

        return redirect('/master/conversation/scenario/' . $request->module_id)
            ->with('success', 'Skenario updated!');
    }

    // Menghapus Data
    public function destroy($id)
    {
        $scenario = ConversationScenario::findOrFail($id);
        $module = Module::find($scenario->module_id);
        
        $scenario->delete();

        return redirect('/master/conversation/scenario/' . $module->id)
            ->with('success', 'Skenario deleted.');
    }
}
