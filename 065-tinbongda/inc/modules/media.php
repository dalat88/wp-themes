<?php
defined('ABSPATH') || exit;

function s251_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s251_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s251_clip_title(string $title): string
{
    $head = trim((string) preg_split('/\s*[|｜]\s*/u', $title)[0]);
    return mb_strlen($head) > 12 ? $head : $title;
}

function s251_view_transfers(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s251_clip_list('chuyển nhượng|transfer|chiêu mộ|gia nhập|signing|signs|hợp đồng|tân binh|rời (?!xuống)|TTCN|chia tay', 24);
    return array(
        'html' => s251_gap('Nguồn chưa có danh sách thương vụ', 'Nguồn dữ liệu không cung cấp phí, hợp đồng hay danh sách cầu thủ đổi đội. Trang không tổng hợp tin đồn thành bảng số liệu.') . ($list['items'] ? s251_section('Video nhắc tới chuyển nhượng', s251_video_grid($list)) : ''),
        'index' => (bool) $list['items'], 'ttl' => 1800,
    );
}
