<?php
defined('ABSPATH') || exit;

function s255_seasons_ready(array $ids): void
{
    $ids = array_map('intval', $ids);
    S255_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
    foreach (array_chunk($ids, 3) as $set) {
        S255_Feed::many(array_map(fn ($id) => "football/leagues/$id/" . s255_fb_season($id) . '.json', $set));
    }
}
