<?php

namespace App\Http\Controllers;

use App\Models\MateriLesson;
use App\Models\MateriLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $levels = MateriLevel::where('is_active', true)
            ->withCount(['lessons' => function ($q) {
                $q->where('is_published', true);
            }])
            ->orderBy('order', 'asc')
            ->get();
        $lessons = MateriLesson::where('is_published', true)->with('level')->get()->keyBy('id');

        return view('pages.home', compact('lessons', 'levels') + ['currentPage' => 'home']);
    }

    public function hiragana(): View
    {
        return view('pages.hiragana', ['currentPage' => 'hiragana']);
    }

    public function katakana(): View
    {
        return view('pages.katakana', ['currentPage' => 'katakana']);
    }

    public function kosakata(): View
    {
        return view('pages.vocabulary', ['currentPage' => 'vocabulary']);
    }

    public function materi(): View
    {
        $levels = MateriLevel::where('is_active', true)
            ->withCount(['lessons' => function ($q) {
                $q->where('is_published', true);
            }])
            ->orderBy('order', 'asc')
            ->get();
        $lessons = MateriLesson::where('is_published', true)->with('level')->get()->keyBy('id');

        return view('pages.materi', compact('lessons', 'levels') + ['currentPage' => 'materi']);
    }

    public function games(): View
    {
        return view('pages.games', ['currentPage' => 'games']);
    }

    public function skyAttack(): View
    {
        return view('pages.monster', ['currentPage' => 'monster']);
    }

    public function legacy(): View
    {
        $levels = MateriLevel::where('is_active', true)
            ->withCount(['lessons' => function ($q) {
                $q->where('is_published', true);
            }])
            ->orderBy('order', 'asc')
            ->get();
        $lessons = MateriLesson::where('is_published', true)->with('level')->get()->keyBy('id');

        return view('legacy.app', compact('lessons', 'levels'));
    }

    public function redirectHome(): RedirectResponse
    {
        return redirect()->route('home');
    }
}
