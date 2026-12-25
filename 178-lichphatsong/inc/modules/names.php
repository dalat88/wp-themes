<?php
defined('ABSPATH') || exit;

function s247_fb_league_of(array $row): array
{
    $row += array('', '', '', '', '', '', '');
    $id = (int) $row[0];
    $names = array('Friendlies' => 'Giao hữu quốc tế', 'Friendlies Clubs' => 'Giao hữu câu lạc bộ', 'Friendlies Women' => 'Giao hữu quốc tế nữ');
    $name = (string) ($row[5] ?: $row[1]);
    $name = array(24 => 'ASEAN Cup', 341 => 'Cúp Quốc gia Việt Nam')[$id] ?? $names[$name] ?? s247_fb_league_name($name, (string) ($row[6] ?: $row[2]));
    return array('id' => $id, 'name' => $name, 'country' => (string) ($row[6] ?: $row[2]), 'flag' => (string) $row[4], 'logo' => $row[3] !== '' ? s247_image('leagues', (string) $row[3]) : '', 'url' => $id ? s247_url('league', array($id, $name)) : '');
}

function s247_group_name(string $name): string
{
    $known = array('Groups' => 'Các đội xếp thứ ba', 'Ranking of third-placed teams' => 'Các đội xếp thứ ba', 'Eastern Conference' => 'Miền Đông', 'Western Conference' => 'Miền Tây', 'East Region' => 'Khu vực Đông', 'West Region' => 'Khu vực Tây');
    if (isset($known[$name])) {
        return $known[$name];
    }
    return (string) preg_replace(array('/^League ([A-D]) - Group (\w+)$/', '/^.*\bGroup (\w{1,2})$/', '/^.*: League phase$/i'), array('Hạng $1, bảng $2', 'Bảng $1', 'Vòng phân hạng'), $name);
}

function s247_fb_fresh(array $event): array
{
    if ($event['state'] === 'ft' || $event['ts'] > time() + 5 * MINUTE_IN_SECONDS || $event['ts'] < time() - 4 * HOUR_IN_SECONDS) {
        return $event;
    }
    $live = s247_fb_live();
    $row = array_column($live['items'], null, 'id')[$event['id']] ?? null;
    if (!$row) {
        return $event;
    }
    foreach (array('home', 'away') as $side) {
        $event[$side] = array('score' => $row[$side]['score'], 'win' => $row[$side]['win']) + $event[$side];
    }
    return array('state' => $row['state'], 'label' => $row['label'], 'note' => $row['note'], 'half' => $row['half'], 'seen' => (int) $live['at']) + $event;
}
