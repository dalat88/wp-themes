<?php
defined('ABSPATH') || exit;

function s263_final_now(int $league, int $season): array
{
    $last = array();
    foreach (s263_fb_league($league, $season)['items'] as $e) {
        $last = $e['state'] === 'ft' && $e['round'] === 'Chung kết' ? $e : $last;
    }
    if (!$last) {
        return array();
    }
    $won = $last['home']['win'] ? 'home' : 'away';
    return array($last[$won]['name'], $last[$won === 'home' ? 'away' : 'home']['name'], s263_event_score($last, '-') . ($last['note'] !== '' && str_starts_with($last['note'], 'Luân lưu') ? ', ' . mb_strtolower($last['note']) : ''));
}
