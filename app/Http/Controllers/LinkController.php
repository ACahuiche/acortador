<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    public function store(Request $request)
    {
        $url = trim($request->original_url);

        if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            $url = 'https://' . $url;
        }

        $code = Str::random(6);

        $link = Link::create([
            'original_url' => $url,
            'short_code' => $code
        ]);

        return redirect('/')->with('success', $code);
    }

    public function redirect($code)
    {
        $link = Link::where('short_code', $code)->firstOrFail();

        $link->increment('clicks');

        return redirect($link->original_url);
    }
}
