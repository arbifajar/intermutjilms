<?php

namespace App\Http\Controllers;

use App\Models\Avatar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AvatarController extends Controller
{
    public function index()
    {
        $avatars = Avatar::orderBy('name', 'asc')->paginate(10);
        return view('avatar.index', compact('avatars'));
    }

    public function create()
    {
        return view('avatar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'gender' => 'required|in:male,female',
            'file_idle' => 'required|image|mimes:gif,webp,png|max:5120',    // Max 5MB
            'file_talking' => 'required|image|mimes:gif,webp,png|max:5120', // Max 5MB
            'description' => 'nullable|string',
            'tts_voice' => ['nullable', \Illuminate\Validation\Rule::in(config('conversation.kokoro.voices'))],
            'tts_speed' => 'nullable|numeric|min:0.7|max:1.3'
        ]);

        // Upload File
        $pathIdle = $request->file('file_idle')->store('avatars', 'public');
        $pathTalking = $request->file('file_talking')->store('avatars', 'public');

        Avatar::create([
            'name' => $request->name,
            'gender' => $request->gender,
            'description' => $request->description,
            'tts_voice' => $request->input('tts_voice'),
            'tts_speed' => $request->input('tts_speed') ?? 1.0,
            'path_idle' => $pathIdle,
            'path_talking' => $pathTalking,
        ]);

        return redirect()->route('avatar.index')->with('success', 'New Avatar added successfully!');
    }

    public function edit($id)
    {
        $avatar = Avatar::findOrFail($id);
        return view('avatar.edit', compact('avatar'));
    }

    public function update(Request $request, $id)
    {
        $avatar = Avatar::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'gender' => 'required|in:male,female',
            'file_idle' => 'nullable|image|mimes:gif,webp,png|max:5120',
            'file_talking' => 'nullable|image|mimes:gif,webp,png|max:5120',
            'description' => 'nullable|string',
            'tts_voice' => ['nullable', \Illuminate\Validation\Rule::in(config('conversation.kokoro.voices'))],
            'tts_speed' => 'nullable|numeric|min:0.7|max:1.3'
        ]);

        // Logic Update File Idle
        if ($request->hasFile('file_idle')) {
            // Hapus file lama
            if ($avatar->path_idle) Storage::disk('public')->delete($avatar->path_idle);
            // Simpan baru
            $avatar->path_idle = $request->file('file_idle')->store('avatars', 'public');
        }

        // Logic Update File Talking
        if ($request->hasFile('file_talking')) {
            if ($avatar->path_talking) Storage::disk('public')->delete($avatar->path_talking);
            $avatar->path_talking = $request->file('file_talking')->store('avatars', 'public');
        }

        $avatar->update([
            'name' => $request->name,
            'gender' => $request->gender,
            'description' => $request->description,
            'tts_voice' => $request->input('tts_voice'),
            'tts_speed' => $request->input('tts_speed') ?? 1.0,
            // Path otomatis terupdate jika ada perubahan diatas
        ]);

        return redirect()->route('avatar.index')->with('success', 'Avatar updated successfully!');
    }

    public function previewVoice(Request $request, \App\Services\ConversationSpeech $speech)
    {
        $data = $request->validate([
            'gender' => 'required|in:male,female',
            'tts_voice' => ['nullable', \Illuminate\Validation\Rule::in(config('conversation.kokoro.voices'))],
            'tts_speed' => 'nullable|numeric|min:0.7|max:1.3',
        ]);
        if (!config('conversation.kokoro.enabled')) return response()->json(['error' => 'Kokoro disabled'], 503);
        $path = $speech->kokoro('Hello! It is lovely to meet you. Shall we practise speaking English together?', $data['gender'], $data['tts_voice'] ?? null, (float) ($data['tts_speed'] ?? 1));
        if (!$path) return response()->json(['error' => 'Voice unavailable'], 503);
        $disk = Storage::disk('public');
        $binary = $disk->get($path);
        $disk->delete($path);
        return response($binary, 200, ['Content-Type' => 'audio/mpeg', 'Cache-Control' => 'no-store']);
    }

    public function destroy($id)
    {
        $avatar = Avatar::findOrFail($id);

        // Hapus File Fisik
        if ($avatar->path_idle) Storage::disk('public')->delete($avatar->path_idle);
        if ($avatar->path_talking) Storage::disk('public')->delete($avatar->path_talking);

        $avatar->delete();

        return redirect()->route('avatar.index')->with('success', 'Avatar deleted.');
    }
}