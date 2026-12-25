<?php
defined('ABSPATH') || exit;

function s272_seasons_ready(array $ids): void
{
    $ids = array_map('intval', $ids);
    S272_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
    foreach (array_chunk($ids, 3) as $set) {
        S272_Feed::many(array_map(fn ($id) => "football/leagues/$id/" . s272_fb_season($id) . '.json', $set));
    }
}
