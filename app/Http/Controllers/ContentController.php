<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Conversation;
use App\Models\Module;
use App\Models\Video;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    function post(Request $request) {
        // dd($request);
        $module = Module::find($request->module_id);
        switch ($module->content) {
            case '1':
                $content = Content::find($request->id);
                $content->title = $request->title;
                $content->description = $request->description;
                $content->text = $request->content;
                $content->save();
                break;
            case '2':
                $content = Video::find($request->id);
                $content->title = $request->title;
                $content->description = $request->description;
                $content->link = $request->link;
                $content->save();
                break;
            case '3':
                $content = Conversation::find($request->id);
                $content->title = $request->title;
                $content->description = $request->description;
                $content->conversation = $request->conversation;
                $content->chat = $request->chat;
                $content->save();
                break;
            default:
                # code...
                break;
        }

        return redirect()->back();
    }
}
