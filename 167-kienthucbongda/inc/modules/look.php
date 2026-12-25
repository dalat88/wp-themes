<?php
defined('ABSPATH') || exit;

const S298_SKETCHES = array(
    'Luật và tình huống' => '<path d="M22 84a30 30 0 1 0 52-22h60V42H58a36 36 0 0 0-36 42z"/><circle cx="52" cy="84" r="12"/><path d="M104 62v-20M96 26l-6-14M112 24l2-16M128 28l10-12"/><path d="m96 96 30-8 14 46-30 9z"/>',
    'Vị trí trên sân' => '<path d="M54 26 22 44l12 30 16-6v68h60V68l16 6 12-30-32-18c-6 14-46 14-52 0z"/><path d="M70 84h20l-12 34"/>',
    'Lối chơi' => '<path d="M14 18h132v124H14zM14 80h132"/><circle cx="80" cy="80" r="20"/><circle cx="38" cy="118" r="8"/><path d="M46 112c30-12 22-50 54-62M88 46l14 2-4 14" stroke-width="4"/><path d="m116 106 14 14m0-14-14 14M38 36l14 14m0-14L38 50"/>',
    'Số liệu' => '<path d="M18 18v122h126"/><path d="M34 140v-34h20v34M66 140V82h20v58M98 140V58h20v82"/><path d="m34 84 28-24 24 10 46-44M116 24h18v18"/>',
    'Giải đấu' => '<path d="M50 20h60v38c0 40-60 40-60 0zM50 30H28c0 28 8 38 26 40M110 30h22c0 28-8 38-26 40M80 88v28M58 140h44l-6-24H64zM48 140h64"/>',
    'Đọc tỷ lệ' => '<path d="M80 18v118M50 136h60M30 40h100M80 18l8 12H72z"/><path d="M30 40 14 86h32zM130 40l-16 46h32zM14 86c0 22 32 22 32 0M114 86c0 22 32 22 32 0"/>',
);

function s298_sketch(string $group, int $size = 160): string
{
    return isset(S298_SKETCHES[$group]) ? '<svg class="s298-sketch" width="' . $size . '" height="' . $size . '" viewBox="0 0 160 160" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . S298_SKETCHES[$group] . '</svg>' : '';
}

function s298_letter(string $word): string
{
    $first = mb_strtoupper(mb_substr($word, 0, 1));
    return $first === 'Đ' ? 'Đ' : (ctype_digit($first) ? '1' : strtoupper(remove_accents($first)));
}

function s298_index(): array
{
    $all = array();
    foreach (S298_TERMS as [$word, $group, $text]) {
        $all[s298_letter($word)][] = array($word, $group, $text);
    }
    $sort = fn (string $s) => strtr(mb_strtolower($s), array('đ' => 'dz'));
    uksort($all, fn ($a, $b) => strcmp($sort((string) $a), $sort((string) $b)));
    foreach ($all as &$set) {
        usort($set, fn ($a, $b) => strcmp(remove_accents($sort($a[0])), remove_accents($sort($b[0]))));
    }
    return $all;
}

function s298_rail(array $letters, string $base = ''): string
{
    return '<nav class="s298-flank" aria-label="Chọn chữ cái">' . implode('', array_map(fn ($l) => '<a href="' . esc_url($base . '#ngan-' . s298_slug(strtr((string) $l, array('Đ' => 'dd')))) . '">' . esc_html((string) $l) . '</a>', $letters)) . '</nav>';
}

function s298_entry(array $term): string
{
    [$word, $group, $text] = $term;
    return '<div class="s298-essay" data-find="' . esc_attr(remove_accents(mb_strtolower($word . ' ' . $text))) . '"><dt>' . esc_html($word) . ' <small>' . esc_html(s298_small_first($group)) . '</small></dt><dd>' . esc_html($text) . '</dd></div>';
}

function s298_ui_event(array $e): string
{
    $open = $e['home']['score'] === '';
    $name = fn (array $t) => '<b' . ($t['win'] ? ' class="s298-lemma-won"' : '') . '>' . esc_html($t['name']) . '</b>';
    $when = s298_weekday(s298_time('Y-m-d', $e['ts'])) . ' ' . s298_time($e['ts'] < strtotime('-200 days') ? 'd/m/Y' : 'd/m', $e['ts']);
    return s298_event_open($e, 's298-lemma') . '<span class="s298-lemma-head">' . $name($e['home']) . ' <i>' . ($open ? 'gặp' : 'đấu') . '</i> ' . $name($e['away']) . '</span><strong>' . esc_html($open ? s298_time('H:i', $e['ts']) : s298_event_score($e, '-')) . '</strong><small class="s298-lemma-text"><time datetime="' . esc_attr(s298_time('c', $e['ts'])) . '">' . esc_html($when . ($open ? '' : ', ' . s298_time('H:i', $e['ts']))) . '</time>. ' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s298_small_first($e['round']) : '')) . '.' . ($e['state'] === 'live' || $e['state'] === 'off' ? ' <em>' . esc_html($e['label']) . '</em>' : '') . '</small>' . s298_event_close($e);
}

function s298_ui_post(array $p): string
{
    return '<article class="s298-slipcard"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . '. <time datetime="' . esc_attr(s298_time('c', $p['ts'])) . '">' . s298_time('d/m/Y', $p['ts']) . '</time></p></article>';
}

function s298_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s298-canvas-head"><div class="s298-canvas-label">' . s298_crumbs() . '<h1 class="s298-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s298-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s298_view_terms(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $all = s298_index();
    $html = '';
    foreach ($all as $letter => $set) {
        $html .= '<section class="s298-letter" id="ngan-' . esc_attr(s298_slug(strtr((string) $letter, array('Đ' => 'dd')))) . '" data-group><h2>' . esc_html((string) $letter) . '</h2><dl>' . implode('', array_map('s298_entry', $set)) . '</dl></section>';
    }
    return array('html' => '<div class="s298-lexicon" data-board>' . s298_rail(array_keys($all)) . '<div><div class="s298-narrow"><label class="s298-narrow-find">' . s298_icon('search', 18) . '<span class="s298-sr">Tìm thuật ngữ</span><input type="search" data-find-input placeholder="Tìm trong ' . count(S298_TERMS) . ' mục từ" autocomplete="off"></label></div>' . $html . '<p class="s298-scoreboard-none" data-none hidden>Không có mục từ nào khớp.</p></div></div>', 'ttl' => DAY_IN_SECONDS);
}
