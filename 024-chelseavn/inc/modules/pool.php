<?php
defined('ABSPATH') || exit;

function s275_seasons_ready(array $ids): void
{
    $ids = array_map('intval', $ids);
    S275_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
    foreach (array_chunk($ids, 3) as $set) {
        S275_Feed::many(array_map(fn ($id) => "football/leagues/$id/" . s275_fb_season($id) . '.json', $set));
    }
}
