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
        return view('pages.home', ['currentPage' => 'home']);
    }

    public function aksaraIndex(): RedirectResponse
    {
        return redirect()->route('aksara.hiragana');
    }

    public function hiragana(): View
    {
        return view('pages.hiragana', [
            'currentPage' => 'aksara',
            'kanaType' => 'hiragana',
        ]);
    }

    public function katakana(): View
    {
        return view('pages.katakana', [
            'currentPage' => 'aksara',
            'kanaType' => 'katakana',
        ]);
    }

    public function redirectOldHiragana(): RedirectResponse
    {
        return redirect()->route('aksara.hiragana', [], 301);
    }

    public function redirectOldKatakana(): RedirectResponse
    {
        return redirect()->route('aksara.katakana', [], 301);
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
