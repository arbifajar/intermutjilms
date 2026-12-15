<?php

namespace App\Services;

use App\Models\ConversationScenario;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\User;

class ConversationAccess
{
    public function authorize(User $user, ConversationScenario $scenario): Module
    {
        abort_unless((int) $user->access_id === 3, 403);
        $module = Module::findOrFail($scenario->module_id);
        abort_unless((int) $module->content === 3, 404);
        app(LearningProgress::class)->authorizeModule($user, $module);
        abort_unless((int) ConversationScenario::where('module_id', $module->id)->oldest('id')->value('id') === (int) $scenario->id, 404);

        return $module;
    }
}
