<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PageController extends Controller
{
    public function homepage()
    {
        $genres = Http::get('https://api.jikan.moe/v4/genres/anime')->json();

        return view('homepage', compact('genres'));
    }

    public function category($id)
    {
        //$genres = Http::get("https://api.jikan.moe/v4/anime?genres=$id")->json();
        $detail = Http::get('https://api.jikan.moe/v4/anime?genres=' . $id)->json();

        return view('category', compact('detail'));
    }

    public function anime($id)
    {
        $anime = Http::get('https://api.jikan.moe/v4/anime/' . $id)->json();

        return view('anime', compact('anime'));
    }
}
