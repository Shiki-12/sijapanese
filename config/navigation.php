<?php

// Navigation items for SIJapanese
// Single source of truth for bottom nav, desktop nav, and footer nav.
// Reordering or adding tabs only requires updating this array.

return [
    [
        'name' => 'materi',
        'label' => 'Materi',
        'route' => 'materi',
        'active_patterns' => ['materi', 'materi.*'],
        'icon' => '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M12 6v14"/></svg>',
    ],
    [
        'name' => 'hiragana',
        'label' => 'Hiragana',
        'route' => 'hiragana',
        'active_patterns' => ['hiragana', 'hiragana.*'],
        'icon' => '<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><text x="12" y="16.5" font-family="\'Shippori Mincho\', \'Klee One\', serif" font-size="13" font-weight="600" text-anchor="middle" fill="currentColor">あ</text></svg>',
    ],
    [
        'name' => 'katakana',
        'label' => 'Katakana',
        'route' => 'katakana',
        'active_patterns' => ['katakana', 'katakana.*'],
        'icon' => '<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><text x="12" y="16.5" font-family="\'Shippori Mincho\', \'Klee One\', serif" font-size="13" font-weight="600" text-anchor="middle" fill="currentColor">ア</text></svg>',
    ],
    [
        'name' => 'vocabulary',
        'label' => 'Kosakata',
        'route' => 'vocabulary',
        'active_patterns' => ['vocabulary', 'vocabulary.*'],
        'icon' => '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3.5" cy="6" r="1.5" fill="currentColor"/><circle cx="3.5" cy="12" r="1.5" fill="currentColor"/><circle cx="3.5" cy="18" r="1.5" fill="currentColor"/></svg>',
    ],
    [
        'name' => 'games',
        'label' => 'Game',
        'route' => 'games',
        'active_patterns' => ['games', 'games.*', 'monster', 'monster.*'],
        'icon' => '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="12" x="2" y="6" rx="6"/><path d="M6 12h4m-2-2v4m10-2h.01m-4 0h.01"/></svg>',
    ],
];
