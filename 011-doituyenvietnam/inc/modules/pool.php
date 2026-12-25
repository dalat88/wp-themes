<?php
defined('ABSPATH') || exit;

function s292_seasons_ready(array $ids): void
{
    $ids = array_map('intval', $ids);
    S292_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
    foreach (array_chunk($ids, 3) as $set) {
        S292_Feed::many(array_map(fn ($id) => "football/leagues/$id/" . s292_fb_season($id) . '.json', $set));
    }
}
