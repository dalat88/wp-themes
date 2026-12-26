<?php
defined('ABSPATH') || exit;

const S204_CLIP_NAMES = array(33 => 'man utd|man united|manchester united', 34 => 'newcastle', 50 => 'man city|manchester city', 47 => 'tottenham|spurs', 39 => 'wolves|wolverhampton', 51 => 'brighton', 48 => 'west ham', 65 => 'nottingham|nott', 541 => 'real madrid', 529 => 'barcelona|barca', 530 => 'atletico', 85 => 'psg|paris saint|paris sg', 157 => 'bayern', 165 => 'dortmund', 168 => 'leverkusen', 505 => 'inter(?! miami)', 489 => 'ac milan|milan(?!o)', 496 => 'juventus|juve', 492 => 'napoli', 497 => 'roma');

function s204_clip_word(array $team): string
{
    $name = trim((string) preg_replace('/\b(?:fc|cf|sc|ac|afc|as|ss|rc|vfl|vfb|sv|fk|club|de|u\d\d)\b/i', ' ', remove_accents($team['name'])));
    return S204_CLIP_NAMES[$team['id']] ?? preg_quote((string) preg_replace('/\s+/', ' ', mb_strtolower($name)), '~');
}

function s204_clips_of(array $e, int $max = 4): array
{
    $a = s204_clip_word($e['home']);
    $b = s204_clip_word($e['away']);
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        foreach (s204_videos($kind, 400)['items'] as $v) {
            $title = mb_strtolower(remove_accents($v['title']));
            if ($a !== '' && $b !== '' && !str_contains($title, 'ban tin') && $v['ts'] > $e['ts'] - 3 * DAY_IN_SECONDS && $v['ts'] < $e['ts'] + 5 * DAY_IN_SECONDS && preg_match("~\b(?:$a)\b~", $title) && preg_match("~\b(?:$b)\b~", $title)) {
                $found[$v['id']] = $v;
            }
        }
    }
    return array_slice(array_values($found), 0, $max);
}

function s204_match_clips(array $e): string
{
    $clips = s204_clips_of($e);
    return $clips ? '<div class="s204-video-grid">' . implode('', array_map('s204_video_card', $clips)) . '</div>' : '';
}

function s204_od_chance(array $prices): array
{
    $prices = array_map('floatval', $prices);
    if (!$prices || min($prices) <= 1) {
        return array();
    }
    $sum = array_sum(array_map(fn ($o) => 1 / $o, $prices));
    return array_map(fn ($o) => 100 / $o / $sum, $prices);
}

function s204_facts(array $m): array
{
    $out = array();
    foreach (array('home', 'away') as $side) {
        $form = array_slice($m['form'][$side], 0, 5);
        $marks = array_column($form, 'res');
        $name = $m['event'][$side]['name'];
        if (count($form) > 2) {
            $goals = array_map(fn ($f) => array_map('intval', explode('-', $f['score'])) + array(0, 0), $form);
            $for = array_sum(array_map(fn ($g, $f) => $g[$f['home'] ? 0 : 1], $goals, $form));
            $over = count(array_filter($goals, fn ($g) => array_sum($g) > 2));
            $out[] = $name . ' thắng ' . count(array_keys($marks, 'W', true)) . ', hoà ' . count(array_keys($marks, 'D', true)) . ', thua ' . count(array_keys($marks, 'L', true)) . ' trong ' . count($form) . ' trận gần nhất, ghi ' . $for . ' bàn.';
            $out[] = $over . ' trong ' . count($form) . ' trận gần nhất của ' . $name . ' có từ 3 bàn trở lên.';
        }
    }
    $n = s204_h2h_count($m);
    if ($n['all'] > 1) {
        $out[] = 'Hai đội đã gặp nhau ' . $n['all'] . ' lần trong dữ liệu: ' . $m['event']['home']['name'] . ' thắng ' . $n['home'] . ', hoà ' . $n['draw'] . ', ' . $m['event']['away']['name'] . ' thắng ' . $n['away'] . '. Trung bình ' . s204_number($n['goals'] / $n['all'], 1) . ' bàn mỗi trận.';
    }
    return $out;
}

function s204_facts_list(array $m): string
{
    $facts = s204_facts($m);
    return $facts ? '<ul class="s204-facts"><li>' . implode('</li><li>', array_map('esc_html', $facts)) . '</li></ul>' : '';
}

function s204_match_jump(array $parts): string
{
    $html = '';
    foreach ($parts as $id => [$name, $body]) {
        $html .= $body === '' ? '' : '<a href="#s204-part-' . $id . '">' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s204-segments s204-jump" aria-label="Mục trong trang" data-scroll>' . $html . '</nav>';
}

function s204_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s204_url('live') ?: s204_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s204_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s204_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s204_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $focus = (string) ($args['focus'] ?? 'live');
    $chance = $m['odds'] ? s204_od_chance($m['odds']) : $m['percent'];
    $odds = s204_match_odds($e);
    $play = s204_match_events($m);
    $stats = s204_match_stats($m);
    $facts = s204_facts_list($m);
    $none = $play . $stats === '' ? s204_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : s204_fb_stop($m);
    $parts = array(
        'live' => array('Diễn biến', $none . s204_section('Diễn biến', $play)),
        'stats' => array('Số liệu', s204_section('Số liệu trận đấu', $stats)),
        'clips' => array('Video', s204_section('Video của trận', s204_match_clips($e))),
        'odds' => array('Giá', $odds === '' ? '' : $odds . s204_od_note()),
        'preview' => array('Nhận định', s204_section('Điểm cần biết trước trận', $facts) . ($chance ? s204_section('Xác suất trước trận', s204_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name']))) : '')),
        'form' => array('Phong độ', s204_section('Phong độ gần đây', s204_match_form($m))),
        'h2h' => array('Đối đầu', s204_section('Lịch sử đối đầu', s204_h2h($m))),
        'lineups' => array('Đội hình', s204_section('Đội hình', s204_match_lineups($m)) . s204_section('Điểm cầu thủ', s204_match_players($m))),
    );
    $order = array('live' => array('live', 'clips', 'stats', 'lineups', 'odds', 'preview', 'form', 'h2h'), 'odds' => array('odds', 'preview', 'form', 'h2h', 'live', 'stats', 'lineups', 'clips'), 'preview' => array('preview', 'form', 'h2h', 'odds', 'lineups', 'live', 'stats', 'clips'), 'stats' => array('stats', 'lineups', 'live', 'form', 'h2h', 'preview', 'odds', 'clips'))[$focus];
    $parts = array_merge(array_flip($order), $parts);
    $body = '';
    foreach ($parts as $id => [, $html]) {
        $body .= $html === '' ? '' : '<div class="s204-part" id="s204-part-' . $id . '">' . $html . '</div>';
    }
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s204_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    $word = array('live' => $e['state'] === 'ft' ? 'Kết quả ' : ($e['state'] === 'live' ? 'Trực tiếp ' : ''), 'odds' => 'Soi kèo ', 'preview' => 'Nhận định ', 'stats' => 'Thống kê ')[$focus];
    return array(
        'title' => $word . $vs . ', ' . s204_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s204_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s204_live('match', s204_match_head($m) . s204_stamp($m) . s204_state($m, '') . s204_match_jump($parts) . $body, $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}
