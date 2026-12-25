<?php
defined('ABSPATH') || exit;

function s255_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s255_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s255_clip_title(string $title): string
{
    $head = trim((string) preg_split('/\s*[|｜]\s*/u', $title)[0]);
    return mb_strlen($head) > 12 ? $head : $title;
}
