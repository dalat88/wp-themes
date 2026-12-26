<?php
defined('ABSPATH') || exit;

const S268_CLIP_NAMES = array(33 => 'man utd|man united|manchester united', 34 => 'newcastle', 50 => 'man city|manchester city', 47 => 'tottenham|spurs', 39 => 'wolves|wolverhampton', 51 => 'brighton', 48 => 'west ham', 65 => 'nottingham|nott', 541 => 'real madrid', 529 => 'barcelona|barca', 530 => 'atletico', 85 => 'psg|paris saint|paris sg', 157 => 'bayern', 165 => 'dortmund', 168 => 'leverkusen', 505 => 'inter(?! miami)', 489 => 'ac milan|milan(?!o)', 496 => 'juventus|juve', 492 => 'napoli', 497 => 'roma');

function s268_clip_word(array $team): string
{
    $name = trim((string) preg_replace('/\b(?:fc|cf|sc|ac|afc|as|ss|rc|vfl|vfb|sv|fk|club|de|u\d\d)\b/i', ' ', remove_accents($team['name'])));
    return S268_CLIP_NAMES[$team['id']] ?? preg_quote((string) preg_replace('/\s+/', ' ', mb_strtolower($name)), '~');
}

function s268_clips_of(array $e, int $max = 4): array
{
    $a = s268_clip_word($e['home']);
    $b = s268_clip_word($e['away']);
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        foreach (s268_videos($kind, 400)['items'] as $v) {
            $title = mb_strtolower(remove_accents($v['title']));
            if ($a !== '' && $b !== '' && !str_contains($title, 'ban tin') && $v['ts'] > $e['ts'] - 3 * DAY_IN_SECONDS && $v['ts'] < $e['ts'] + 5 * DAY_IN_SECONDS && preg_match("~\b(?:$a)\b~", $title) && preg_match("~\b(?:$b)\b~", $title)) {
                $found[$v['id']] = $v;
            }
        }
    }
    return array_slice(array_values($found), 0, $max);
}

function s268_match_clips(array $e): string
{
    $clips = s268_clips_of($e);
    return $clips ? '<div class="s268-video-grid">' . implode('', array_map('s268_video_card', $clips)) . '</div>' : '';
}

function s268_od_chance(array $prices): array
{
    $prices = array_map('floatval', $prices);
    if (!$prices || min($prices) <= 1) {
        return array();
    }
    $sum = array_sum(array_map(fn ($o) => 1 / $o, $prices));
    return array_map(fn ($o) => 100 / $o / $sum, $prices);
}

function s268_facts(array $m): array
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
    $n = s268_h2h_count($m);
    if ($n['all'] > 1) {
        $out[] = 'Hai đội đã gặp nhau ' . $n['all'] . ' lần trong dữ liệu: ' . $m['event']['home']['name'] . ' thắng ' . $n['home'] . ', hoà ' . $n['draw'] . ', ' . $m['event']['away']['name'] . ' thắng ' . $n['away'] . '. Trung bình ' . s268_number($n['goals'] / $n['all'], 1) . ' bàn mỗi trận.';
    }
    return $out;
}

function s268_facts_list(array $m): string
{
    $facts = s268_facts($m);
    return $facts ? '<ul class="s268-facts"><li>' . implode('</li><li>', array_map('esc_html', $facts)) . '</li></ul>' : '';
}

function s268_match_jump(array $parts): string
{
    $html = '';
    foreach ($parts as $id => [$name, $body]) {
        $html .= $body === '' ? '' : '<a href="#s268-part-' . $id . '">' . esc_html($name) . '</a>';
    }
    return $html === '' ? '' : '<nav class="s268-tabline s268-jump" aria-label="Mục trong trang" data-scroll>' . $html . '</nav>';
}

function s268_view_match(array $args, string $tail): ?array
{
    if ($tail === '') {
        $list = s268_url('live') ?: s268_url('fixtures');
        return $list ? array('go' => $list) : null;
    }
    if (!preg_match('/^(\d{1,6})-(\d{1,10})(?:-([a-z0-9-]*))?$/D', $tail, $x)) {
        return null;
    }
    $m = s268_fb_match_or_plan((int) $x[1], (int) $x[2]);
    if (!$m['event']) {
        return $m['state'] === 'missing' ? null : array('title' => 'Trận đấu') + s268_problem($m, 'Nguồn chưa có dữ liệu trận này.');
    }
    $e = $m['event'];
    if ($e['url'] !== '' && basename(untrailingslashit($e['url'])) !== $tail) {
        return array('go' => $e['url']);
    }
    foreach ($e['state'] === 'unk' ? s268_fb_league((int) $x[1])['items'] : array() as $row) {
        if ((string) $row['id'] === (string) $e['id'] && $row['state'] === 'ft') {
            $e = $m['event'] = $row;
        }
    }
    $vs = $e['home']['name'] . ' vs ' . $e['away']['name'];
    $focus = (string) ($args['focus'] ?? 'live');
    $chance = $m['odds'] ? s268_od_chance($m['odds']) : $m['percent'];
    $play = s268_match_events($m);
    $stats = s268_match_stats($m);
    $facts = s268_facts_list($m);
    $none = $play . $stats === '' ? s268_gap($e['state'] === 'ns' ? 'Trận chưa bắt đầu' : 'Chưa có diễn biến', $e['state'] === 'ns' ? 'Đội hình thường có khoảng một giờ trước trận. Diễn biến và số liệu xuất hiện khi bóng lăn.' : 'Nguồn không cung cấp diễn biến chi tiết cho trận này.') : s268_fb_stop($m);
    $parts = array(
        'live' => array('Diễn biến', $none . s268_section('Diễn biến', $play)),
        'stats' => array('Số liệu', s268_section('Số liệu trận đấu', $stats)),
        'clips' => array('Video', s268_section('Video của trận', s268_match_clips($e))),
        'preview' => array('Nhận định', s268_section('Điểm cần biết trước trận', $facts) . ($chance ? s268_section('Xác suất trước trận', s268_chance($chance, array($e['home']['name'], 'Hoà', $e['away']['name']))) : '')),
        'form' => array('Phong độ', s268_section('Phong độ gần đây', s268_match_form($m))),
        'h2h' => array('Đối đầu', s268_section('Lịch sử đối đầu', s268_h2h($m))),
        'lineups' => array('Đội hình', s268_section('Đội hình', s268_match_lineups($m)) . s268_section('Điểm cầu thủ', s268_match_players($m))),
    );
    $order = array('live' => array('live', 'clips', 'stats', 'lineups', 'preview', 'form', 'h2h'), 'preview' => array('preview', 'form', 'h2h', 'lineups', 'live', 'stats', 'clips'), 'stats' => array('stats', 'lineups', 'live', 'form', 'h2h', 'preview', 'clips'))[$focus];
    $parts = array_merge(array_flip($order), $parts);
    $body = '';
    foreach ($parts as $id => [, $html]) {
        $body .= $html === '' ? '' : '<div class="s268-part" id="s268-part-' . $id . '">' . $html . '</div>';
    }
    $zone = in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < time() + 2 * HOUR_IN_SECONDS;
    $schema = array('@type' => 'SportsEvent', 'name' => $vs, 'startDate' => s268_time('c', $e['ts']), 'url' => $e['url'], 'sport' => 'Football', 'eventStatus' => 'https://schema.org/' . ($e['label'] === 'Hoãn' ? 'EventPostponed' : ($e['state'] === 'off' ? 'EventCancelled' : 'EventScheduled')), 'homeTeam' => array('@type' => 'SportsTeam', 'name' => $e['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $e['away']['name']));
    if ($e['venue'] !== '') {
        $schema['location'] = array('@type' => 'Place', 'name' => $e['venue']);
    }
    $word = array('live' => $e['state'] === 'ft' ? 'Kết quả ' : ($e['state'] === 'live' ? 'Trực tiếp ' : ''), 'preview' => 'Nhận định ', 'stats' => 'Thống kê ')[$focus];
    return array(
        'title' => $word . $vs . ', ' . s268_time('d/m/Y', $e['ts']), 'lead' => '', 'desc' => s268_event_words($e) . '. Diễn biến, đội hình, số liệu và lịch sử đối đầu.',
        'html' => s268_live('match', s268_match_head($m) . s268_stamp($m) . s268_state($m, '') . s268_match_jump($parts) . $body, $zone),
        'crumbs' => array_values(array_filter(array(array($e['league']['name'], $e['league']['url'])), fn ($c) => $c[1] !== '')),
        'ttl' => $e['state'] === 'live' ? 30 : 600, 'schema' => array($schema),
    );
}
