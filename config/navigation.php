<?php

// Navigation items for SIJapanese multi-page layout
// Used by header.blade.php and bottom-nav.blade.php

return [
    [
        'name' => 'home',
        'label' => 'Beranda',
        'short_label' => 'Beranda',
        'route' => 'home',
        'icon' => '<svg viewBox="0 0 24 24" class="svg-icon"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        'bottom_nav' => true,
    ],
    [
        'name' => 'materi',
        'label' => 'Materi',
        'short_label' => 'Materi',
        'route' => 'materi',
        'icon' => '<svg viewBox="0 0 24 24" class="svg-icon"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M12 6v14"/></svg>',
        'bottom_nav' => true,
    ],
    [
        'name' => 'hiragana',
        'label' => 'Hiragana',
        'short_label' => 'Hiragana',
        'route' => 'hiragana',
        'kana' => 'あ',
        'bottom_nav' => true,
    ],
    [
        'name' => 'katakana',
        'label' => 'Katakana',
        'short_label' => 'Katakana',
        'route' => 'katakana',
        'kana' => 'ア',
        'bottom_nav' => true,
    ],
    [
        'name' => 'vocabulary',
        'label' => 'Kosakata',
        'short_label' => 'Kosakata',
        'route' => 'vocabulary',
        'icon' => '<svg viewBox="0 0 24 24" class="svg-icon"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10M6 10h10"/></svg>',
        'bottom_nav' => false,
    ],
    [
        'name' => 'games',
        'label' => 'Mini Games',
        'short_label' => 'Game',
        'route' => 'games',
        'icon' => '<svg viewBox="0 0 24 24" class="svg-icon"><rect width="20" height="12" x="2" y="6" rx="6"/><path d="M6 12h4m-2-2v4m10-2h.01m-4 0h.01"/></svg>',
        'bottom_nav' => true,
    ],
];
