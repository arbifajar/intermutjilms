<?php

namespace App\Http\Controllers;

class NinjarestapiController extends Controller
{
    public static function getRandomQuotes()
    {
        // A dashboard must remain available without a third-party quotation service.
        return response()->json(['quote' => 'Practice a little every day. Progress comes with persistence.', 'author' => 'Learning reminder']);
    }
}
