<?php
defined('ABSPATH') || exit;

function s279_seasons_ready(array $ids): void
{
    $ids = array_map('intval', $ids);
    S279_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
    foreach (array_chunk($ids, 3) as $set) {
        S279_Feed::many(array_map(fn ($id) => "football/leagues/$id/" . s279_fb_season($id) . '.json', $set));
    }
}
