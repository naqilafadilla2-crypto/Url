<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Link;
use App\Services\ShortenerService;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    public function store(Request $request) {
    $request->validate([
        'long_url' => 'required|url',
        'group_id' => 'nullable|exists:groups,id'
    ]);

    $link = Link::create([
        'user_id' => auth()->id(),
        'long_url' => $request->long_url,
        'group_id' => $request->group_id,
        'short_code' => Str::random(10), // Placeholder
    ]);

    // Update dengan Base62 asli
    $link->update(['short_code' => ShortenerService::encode($link->id)]);

    return response()->json($link);
}


}
