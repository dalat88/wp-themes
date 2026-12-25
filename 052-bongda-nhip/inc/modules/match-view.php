<?php
defined('ABSPATH') || exit;

function bznh_match_sections(array $d): array
{
    $m = $d['match'];
    $home_id = $m['home']['id'];
    $side = fn ($tid) => (int) $tid === $home_id ? 'home' : 'away';
    $panels = array();

    if ($d['events']) {
        $events = $d['events'];
        usort($events, fn ($a, $b) => array((int) $a['el'], (int) $a['ex']) <=> array((int) $b['el'], (int) $b['ex']));
        $html = '<ol class="bznh-moments">';
        foreach ($events as $e) {
            $type = strtolower((string) $e['type']);
            $detail = (string) $e['detail'];
            [$icon, $label] = match (true) {
                $type === 'goal' && $detail === 'Own Goal' => array('owngoal', 'Phản lưới nhà'),
                $type === 'goal' && $detail === 'Penalty' => array('goal', 'Phạt đền'),
                $type === 'goal' && $detail === 'Missed Penalty' => array('miss', 'Hỏng phạt đền'),
                $type === 'goal' => array('goal', 'Bàn thắng'),
                $type === 'card' && $detail === 'Yellow Card' => array('yellow', 'Thẻ vàng'),
                $type === 'card' => array('red', $detail === 'Second Yellow card' ? 'Thẻ vàng thứ hai' : 'Thẻ đỏ'),
                $type === 'subst' => array('sub', 'Thay người'),
                $type === 'var' => array('var', 'VAR · ' . $detail),
                default => array('note', $detail),
            };
            $who = '<b>' . esc_html($type === 'subst' ? ($e['an'] ?: $e['pn']) : $e['pn']) . '</b>';
            if ($type === 'subst' && $e['an']) {
                $who .= '<small>Ra: ' . esc_html($e['pn']) . '</small>';
            } elseif ($type === 'goal' && $e['an']) {
                $who .= '<small>Kiến tạo: ' . esc_html($e['an']) . '</small>';
            } else {
                $who .= '<small>' . esc_html($label) . '</small>';
            }
            $html .= sprintf(
                '<li class="bznh-when-%s"><span class="bznh-moments-min">%s\'</span><span class="bznh-occurrence bznh-when-%s" title="%s" role="img" aria-label="%4$s"></span><span class="bznh-moments-sender">%s</span></li>',
                $side($e['tid']),
                esc_html($e['el'] . ($e['ex'] ? '+' . $e['ex'] : '')),
                $icon,
                esc_attr($label),
                $who
            );
        }
        $panels['dien-bien'] = array('Diễn biến', $html . '</ol>');
    }

    if ($d['stats']) {
        $labels = array(
            'Ball Possession' => 'Kiểm soát bóng', 'expected_goals' => 'Bàn thắng kỳ vọng (xG)', 'Total Shots' => 'Tổng cú sút',
            'Shots on Goal' => 'Sút trúng đích', 'Shots off Goal' => 'Sút ra ngoài', 'Blocked Shots' => 'Sút bị chặn',
            'Shots insidebox' => 'Sút trong vòng cấm', 'Shots outsidebox' => 'Sút ngoài vòng cấm', 'Corner Kicks' => 'Phạt góc',
            'Fouls' => 'Phạm lỗi', 'Offsides' => 'Việt vị', 'Yellow Cards' => 'Thẻ vàng', 'Red Cards' => 'Thẻ đỏ',
            'Goalkeeper Saves' => 'Cứu thua', 'Total passes' => 'Tổng đường chuyền', 'Passes accurate' => 'Chuyền chính xác',
            'Passes %' => 'Tỷ lệ chuyền chính xác', 'goals_prevented' => 'Bàn thua ngăn chặn', 'Free Kicks' => 'Đá phạt',
        );
        $html = '<ul class="bznh-scores">';
        foreach ($d['stats'] as $s) {
            $h = (float) str_replace('%', '', (string) $s['home']);
            $a = (float) str_replace('%', '', (string) $s['away']);
            $total = $h + $a;
            $hp = $total > 0 ? round($h / $total * 100) : 50;
            $html .= sprintf(
                '<li><span class="bznh-scores-v">%s</span><span class="bznh-scores-lettering">%s</span><span class="bznh-scores-v">%s</span><span class="bznh-scores-ledge" style="--bznh-h:%d%%"><i></i><i></i></span></li>',
                esc_html((string) ($s['home'] ?? '0')),
                esc_html($labels[$s['type']] ?? $s['type']),
                esc_html((string) ($s['away'] ?? '0')),
                $hp
            );
        }
        $panels['thong-ke'] = array('Thống kê', $html . '</ul>');
    }

    if ($d['xi']) {
        $teams = array('home' => array(), 'away' => array());
        foreach ($d['xi'] as $p) {
            [$row, $col] = array_map('intval', explode(':', (string) $p['grid'] . ':0'));
            $teams[$side($p['tid'])][$row][$col] = $p;
        }
        $half = function (array $lines, bool $reverse): string {
            ksort($lines);
            if ($reverse) {
                $lines = array_reverse($lines, true);
            }
            $html = '';
            foreach ($lines as $line) {
                ksort($line);
                $html .= '<div class="bznh-inputrow-wire">';
                foreach ($line as $p) {
                    $html .= '<span class="bznh-manmark"><b>' . (int) $p['num'] . '</b><small>' . esc_html($p['name']) . '</small></span>';
                }
                $html .= '</div>';
            }
            return $html;
        };
        $info = array();
        foreach ($d['lineups'] as $l) {
            $info[$side($l['tid'])] = $l;
        }
        $lists = '';
        foreach (array('home', 'away') as $s) {
            $xi = array_filter($d['xi'], fn ($p) => $side($p['tid']) === $s);
            $subs = array_filter($d['subs'], fn ($p) => $side($p['tid']) === $s);
            $item = fn ($p) => '<li><b>' . (int) $p['num'] . '</b>' . esc_html($p['name']) . '<small>' . esc_html((string) $p['pos']) . '</small></li>';
            $coach = isset($info[$s]) && $info[$s]['coach_name'] ? '<p class="bznh-headcoach">' . bznh_img('coachs', $info[$s]['coach_photo'] ?: $info[$s]['coach_id'], 'HLV ' . $info[$s]['coach_name'], 28) . '<span><small>Huấn luyện viên</small>' . esc_html($info[$s]['coach_name']) . '</span></p>' : '';
            $lists .= '<div class="bznh-lineupbox"><h3>' . bznh_img('teams', $m[$s]['logo'], 'Logo ' . $m[$s]['name'], 20) . esc_html($m[$s]['name']) . ' <small>' . esc_html($info[$s]['formation'] ?? '') . '</small></h3>'
                . $coach . '<ul>' . implode('', array_map($item, $xi)) . '</ul>'
                . ($subs ? '<h4>Dự bị</h4><ul class="bznh-when-subs">' . implode('', array_map($item, $subs)) . '</ul>' : '') . '</div>';
        }
        $panels['doi-hinh'] = array('Đội hình', '<div class="bznh-inputrow"><div class="bznh-inputrow-half bznh-when-home">' . $half($teams['home'], false) . '</div><div class="bznh-inputrow-half bznh-when-away">' . $half($teams['away'], true) . '</div></div><div class="bznh-squadsheets">' . $lists . '</div>');
    }

    if ($d['players']) {
        $pos = array('G' => 'TM', 'D' => 'HV', 'M' => 'TV', 'F' => 'TĐ');
        $tabs = '';
        $html = '';
        foreach (array('home', 'away') as $s) {
            $rows = array_values(array_filter($d['players'], fn ($p) => (int) $p['tid'] === $m[$s]['id'] && (int) $p['mins'] > 0));
            usort($rows, fn ($a, $b) => array((bool) $a['sub'], -(float) $a['rating']) <=> array((bool) $b['sub'], -(float) $b['rating']));
            if (!$rows) {
                continue;
            }
            $first = $tabs === '';
            $tabs .= '<button type="button" role="tab" id="bznh-pt-' . $s . '-tab" aria-controls="bznh-pt-' . $s . '" aria-selected="' . ($first ? 'true' : 'false') . '"' . ($first ? '' : ' tabindex="-1"') . '>'
                . bznh_img('teams', $m[$s]['logo'], 'Logo ' . $m[$s]['name'], 20) . '<span>' . esc_html($m[$s]['name']) . '</span></button>';
            $html .= '<div role="tabpanel" id="bznh-pt-' . $s . '" aria-labelledby="bznh-pt-' . $s . '-tab"' . ($first ? '' : ' hidden') . '>'
                . '<div class="bznh-tableau-casing"><table class="bznh-tableau bznh-when-pstats"><thead><tr><th class="bznh-when-team">Cầu thủ</th><th>Điểm</th><th>Phút</th><th>Bàn</th><th>KT</th><th class="bznh-when-wide">Sút</th><th class="bznh-when-wide">Chuyền</th><th class="bznh-when-wide">Tắc</th><th class="bznh-when-wide">Thẻ</th></tr></thead><tbody>';
            foreach ($rows as $p) {
                $rating = (float) $p['rating'];
                $tone = $rating >= 7.5 ? 'hi' : ($rating >= 6.5 ? 'mid' : ($rating > 0 ? 'lo' : ''));
                $cards = str_repeat('<i class="bznh-section-y"></i>', (int) $p['yellow']) . str_repeat('<i class="bznh-section-r"></i>', (int) $p['red']);
                $html .= sprintf(
                    '<tr><td class="bznh-when-team">%s<span><b>%s</b><small>%s%s%s</small></span></td><td>%s</td><td>%d\'</td><td>%s</td><td>%s</td><td class="bznh-when-wide">%d<small>/%d</small></td><td class="bznh-when-wide">%d<small>/%d</small></td><td class="bznh-when-wide">%d</td><td class="bznh-when-wide">%s</td></tr>',
                    bznh_img('players', $p['photo'] ?: $p['pid'], 'Ảnh ' . $p['name'], 28),
                    esc_html($p['name']),
                    $p['num'] ? '#' . (int) $p['num'] . ' · ' : '',
                    esc_html($pos[$p['pos']] ?? (string) $p['pos']),
                    $p['captain'] ? ' · Đội trưởng' : ($p['sub'] ? ' · Vào sân' : ''),
                    $tone ? '<span class="bznh-ratecount bznh-when-' . $tone . '">' . esc_html(number_format($rating, 1)) . '</span>' : '–',
                    (int) $p['mins'],
                    (int) $p['goals'] ? '<b>' . (int) $p['goals'] . '</b>' : '0',
                    (int) $p['assists'] ? '<b>' . (int) $p['assists'] . '</b>' : '0',
                    (int) $p['shots_on'],
                    (int) $p['shots'],
                    (int) $p['pass_acc'],
                    (int) $p['passes'],
                    (int) $p['tackles'],
                    $cards ?: '–'
                );
            }
            $html .= '</tbody></table></div></div>';
        }
        if ($html) {
            $panels['cau-thu'] = array('Cầu thủ', '<div class="bznh-teamseg" data-tabs><div class="bznh-part" role="tablist" aria-label="Chọn đội">' . $tabs . '</div>' . $html . '</div>');
        }
    }

    if ($form = bznh_match_form_html($d)) {
        $panels['phong-do'] = array('Phong độ', $form);
    }

    if ($d['h2h']) {
        $h2h = array_slice($d['h2h'], 0, 10);
        $sum = array('w' => 0, 'd' => 0, 'l' => 0);
        foreach ($h2h as $x) {
            if (bznh_state($x) !== 'done') {
                continue;
            }
            $diff = ($x['home']['id'] === $home_id ? 1 : -1) * ((int) $x['gh'] - (int) $x['ga']);
            $sum[$diff > 0 ? 'w' : ($diff < 0 ? 'l' : 'd')]++;
        }
        $summary = sprintf(
            '<div class="bznh-dualsum"><span><b>%d</b>%s thắng</span><span><b>%d</b>Hòa</span><span><b>%d</b>%s thắng</span></div>',
            $sum['w'], esc_html($m['home']['name']), $sum['d'], $sum['l'], esc_html($m['away']['name'])
        );
        $panels['doi-dau'] = array('Đối đầu', $summary . '<div class="bznh-cluster-series">' . implode('', array_map(fn ($x) => bznh_match_html($x, array('date' => true)), $h2h)) . '</div>');
    }

    if ($d['table']) {
        $panels['bxh'] = array('BXH', bznh_table($d['table'], array('highlight' => array($m['home']['id'], $m['away']['id']))));
    }

    if ($d['odds'] || $d['books']) {
        $o = $d['odds'];
        $op = $o['open'] ?? array();
        $main = $o ? current(array_filter($d['books'], fn ($b) => $b['book'] === $o['book'])) : false;
        foreach ($o ? array('ah', 'ou') : array() as $k) {
            $now = $o[$k][0] ?? null;
            if ($main && $main[$k] && is_numeric($now) && (float) $main[$k][0] === (float) $now) {
                $op[$k] = array($op[$k][0] ?? null, $main[$k][1][1], $main[$k][2][1]);
            } elseif (is_numeric($now) && is_numeric($op[$k][0] ?? null) && (float) $op[$k][0] !== (float) $now) {
                $op[$k] = array($op[$k][0]);
            }
        }
        $row = function (string $title, array $values, array $open, array $labels, bool $line) {
            if (!$values) {
                return '';
            }
            $cell = function (int $k, string $label) use ($values, $open) {
                return isset($values[$k]) && $values[$k] !== '' && $values[$k] !== null
                    ? '<td><small>' . esc_html($label) . '</small>' . bznh_odd($values[$k], $open[$k] ?? null) . '</td>'
                    : '<td class="bznh-when-none">—</td>';
            };
            $html = '<tr><th scope="row">' . esc_html($title) . '</th>'
                . ($line ? '<td class="bznh-when-line">' . bznh_odd($values[0], $open[0] ?? null) . '</td>' : '<td class="bznh-when-none">—</td>');
            if (count($labels) === 3) {
                $html .= $cell(0, $labels[0]) . $cell(1, $labels[1]) . $cell(2, $labels[2]);
            } else {
                $off = $line ? 1 : 0;
                $html .= $cell($off, $labels[0]) . '<td class="bznh-when-none">—</td>' . $cell($off + 1, $labels[1]);
            }
            return $html . '</tr>';
        };
        $html = '<div class="bznh-changerow">';
        if ($o) {
            $full = $row('1X2', $o['mw'], $op['mw'] ?? array(), array('Chủ', 'Hòa', 'Khách'), false)
                . $row('Châu Á', $o['ah'], $op['ah'] ?? array(), array('Chủ', 'Khách'), true)
                . $row('Tài xỉu', $o['ou'], $op['ou'] ?? array(), array('Tài', 'Xỉu'), true)
                . $row('Hai đội ghi bàn', $o['btts'], $op['btts'] ?? array(), array('Có', 'Không'), false)
                . $row('Chẵn / lẻ', $o['oe'], $op['oe'] ?? array(), array('Lẻ', 'Chẵn'), false);
            $half = $row('1X2', $o['h1_mw'], $op['h1_mw'] ?? array(), array('Chủ', 'Hòa', 'Khách'), false)
                . $row('Châu Á', $o['h1_ah'], $op['h1_ah'] ?? array(), array('Chủ', 'Khách'), true)
                . $row('Tài xỉu', $o['h1_ou'], $op['h1_ou'] ?? array(), array('Tài', 'Xỉu'), true);
            $html .= '<h3 class="bznh-changerow-topic">' . (!empty($o['live']) ? 'Kèo trực tiếp <small>▲▼ so với lần cập nhật trước</small>' : 'Kèo chính' . ($o['book'] ? ' <small>' . esc_html($o['book']) . ' · ▲▼ so với giá mở cửa</small>' : '')) . '</h3>'
                . '<div class="bznh-tableau-casing"><table class="bznh-oversize"><thead><tr><th>Thị trường</th><th>Kèo</th><th>Cửa trên</th><th>Hòa</th><th>Cửa dưới</th></tr></thead><tbody>'
                . ($full ? '<tr class="bznh-when-group"><th colspan="5">Cả trận</th></tr>' . $full : '')
                . ($half ? '<tr class="bznh-when-group"><th colspan="5">Hiệp 1</th></tr>' . $half : '')
                . '</tbody></table></div>';
        }
        if ($d['books']) {
            $best = array();
            foreach (array(0, 1, 2) as $i) {
                $best[$i] = max(array_map(fn ($r) => (float) ($r['mw'][$i][0] ?? 0), $d['books']));
            }
            $html .= '<h3 class="bznh-changerow-topic">So sánh các nguồn giá <small>' . count($d['books']) . ' nguồn</small></h3>'
                . '<div class="bznh-tableau-casing"><table class="bznh-oversize bznh-ratetable"><thead>'
                . '<tr><th rowspan="2" class="bznh-when-book">Nguồn</th><th colspan="3">1X2</th><th colspan="3">Châu Á</th><th colspan="3">Tài xỉu</th></tr>'
                . '<tr><th>1</th><th>X</th><th>2</th><th>Kèo</th><th>Chủ</th><th>Khách</th><th>Kèo</th><th>Tài</th><th>Xỉu</th></tr></thead><tbody>';
            foreach ($d['books'] as $r) {
                $html .= '<tr' . ($o && $r['book'] === $o['book'] ? ' class="bznh-when-main"' : '') . '><th class="bznh-when-book">' . esc_html($r['book']) . '</th>';
                foreach (array(0, 1, 2) as $i) {
                    $c = $r['mw'][$i] ?? null;
                    $html .= '<td>' . ($c ? bznh_odd($c[0], $c[1], (float) $c[0] === $best[$i] ? 'bznh-when-best' : '') : '—') . '</td>';
                }
                foreach (array('ah', 'ou') as $k) {
                    $x = $r[$k];
                    $html .= $x ? '<td class="bznh-when-line">' . esc_html($x[0]) . '</td><td>' . bznh_odd($x[1][0], $x[1][1]) . '</td><td>' . bznh_odd($x[2][0], $x[2][1]) . '</td>' : '<td colspan="3" class="bznh-when-none">—</td>';
                }
                $html .= '</tr>';
            }
            $html .= '</tbody></table></div>';
        }
        if (!empty($o['cs'])) {
            $cs = array_values(array_filter($o['cs'], fn ($c) => is_array($c) && isset($c[0], $c[1]) && is_numeric($c[1])));
            usort($cs, fn ($a, $b) => (float) $a[1] <=> (float) $b[1]);
            $cs = array_slice($cs, 0, 12);
            $was = array_column(array_filter($op['cs'] ?? array(), 'is_array'), 1, 0);
            $html .= '<h3 class="bznh-changerow-topic">Tỷ số chính xác <small>' . esc_html($o['book']) . '</small></h3>'
                . '<div class="bznh-tableau-casing"><table class="bznh-oversize bznh-when-cs"><tbody><tr><th scope="row">Tỷ số</th>'
                . implode('', array_map(fn ($c) => '<td><b>' . esc_html(str_replace(':', '-', $c[0])) . '</b></td>', $cs))
                . '</tr><tr><th scope="row">Tỷ lệ</th>'
                . implode('', array_map(fn ($c) => '<td>' . bznh_odd($c[1], $was[$c[0]] ?? null) . '</td>', $cs))
                . '</tr></tbody></table></div>';
        }
        $html .= '</div>';
        $panels['ty-le'] = array('Tỷ lệ', $html);
    }

    if (!empty($d['prediction']['percent'])) {
        $p = $d['prediction'];
        $pct = array_map(fn ($v) => (int) $v, (array) $p['percent']);
        $comment = array('Win or draw' => 'thắng hoặc hòa', 'Win' => 'thắng');
        $winner = !empty($p['winner'][1]) ? '<p class="bznh-bubble-choose">Thiên hướng: <b>' . esc_html($p['winner'][1]) . '</b> ' . esc_html($comment[$p['winner'][2] ?? ''] ?? '') . '</p>' : '';
        $html = '<div class="bznh-bubble" style="--bznh-h:' . $pct[0] . '%;--bznh-d:' . ($pct[1] ?? 0) . '%;--bznh-a:' . ($pct[2] ?? 0) . '%"><div class="bznh-bubble-ledge"><i></i><i></i><i></i></div><div class="bznh-bubble-labels">'
            . '<span>' . esc_html($m['home']['name']) . ' <b>' . $pct[0] . '%</b></span><span>Hòa <b>' . ($pct[1] ?? 0) . '%</b></span><span>' . esc_html($m['away']['name']) . ' <b>' . ($pct[2] ?? 0) . '%</b></span></div></div>'
            . $winner;
        if ($d['form']['home'] || $d['form']['away']) {
            $html .= '<p class="bznh-bubble-formbox"><span>Phong độ ' . esc_html($m['home']['name']) . '</span>' . bznh_form($d['form']['home']) . '</p><p class="bznh-bubble-formbox"><span>Phong độ ' . esc_html($m['away']['name']) . '</span>' . bznh_form($d['form']['away']) . '</p>';
        }
        $panels['nhan-dinh'] = array('Nhận định', $html);
    }

    return (array) apply_filters('bznh_match_sections', $panels, $d);
}

function bznh_match_recent(array $d, string $s, int $limit = 5): array
{
    $m = $d['match'];
    $rows = array_filter($d['context'][$s]['recent'] ?? array(), fn ($x) => $x['ts'] < $m['ts'] && in_array($x['code'], array('FT', 'AET', 'PEN'), true) && $x['gh'] !== null);
    usort($rows, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array_slice(array_values($rows), 0, $limit);
}

function bznh_match_form_stats(array $rows, int $team): array
{
    $t = array('n' => 0, 'w' => 0, 'd' => 0, 'l' => 0, 'gf' => 0, 'ga' => 0, 'clean' => 0, 'btts' => 0, 'over' => 0, 'form' => '');
    foreach ($rows as $x) {
        $home = $x['home']['id'] === $team;
        $gf = (int) ($home ? $x['gh'] : $x['ga']);
        $ga = (int) ($home ? $x['ga'] : $x['gh']);
        $t['n']++;
        $t['gf'] += $gf;
        $t['ga'] += $ga;
        $r = $gf <=> $ga;
        $t[$r > 0 ? 'w' : ($r < 0 ? 'l' : 'd')]++;
        $t['form'] = ($r > 0 ? 'W' : ($r < 0 ? 'L' : 'D')) . $t['form'];
        $t['clean'] += (int) ($ga === 0);
        $t['btts'] += (int) ($gf > 0 && $ga > 0);
        $t['over'] += (int) ($gf + $ga > 2);
    }
    return $t;
}

function bznh_match_team_recent_html(array $d, string $s): string
{
    $rows = bznh_match_recent($d, $s);
    if (!$rows) {
        return '';
    }
    $team = $d['match'][$s];
    $t = bznh_match_form_stats($rows, $team['id']);
    return '<div class="bznh-last"><p class="bznh-last-hdr">' . bznh_img('teams', $team['logo'], 'Logo ' . $team['name'], 20) . esc_html($team['name']) . bznh_form($t['form']) . '</p>'
        . '<div class="bznh-cluster-series">' . implode('', array_map(fn ($x) => bznh_match_html($x, array('date' => true)), $rows)) . '</div></div>';
}

function bznh_match_form_html(array $d, bool $lists = true): string
{
    $m = $d['match'];
    $rows = array('home' => bznh_match_recent($d, 'home'), 'away' => bznh_match_recent($d, 'away'));
    if (!$rows['home'] && !$rows['away']) {
        return '';
    }
    $t = array('home' => bznh_match_form_stats($rows['home'], $m['home']['id']), 'away' => bznh_match_form_stats($rows['away'], $m['away']['id']));
    $avg = fn ($s, $k) => $t[$s]['n'] ? round($t[$s][$k] / $t[$s]['n'], 1) : 0;
    $lines = array(
        array('Thắng', $t['home']['w'], $t['away']['w']),
        array('Hòa', $t['home']['d'], $t['away']['d']),
        array('Thua', $t['home']['l'], $t['away']['l']),
        array('Bàn thắng / trận', $avg('home', 'gf'), $avg('away', 'gf')),
        array('Bàn thua / trận', $avg('home', 'ga'), $avg('away', 'ga')),
        array('Giữ sạch lưới', $t['home']['clean'], $t['away']['clean']),
        array('Hai đội ghi bàn', $t['home']['btts'], $t['away']['btts']),
        array('Trên 2.5 bàn', $t['home']['over'], $t['away']['over']),
    );
    $html = '<div class="bznh-formintro"><span>' . bznh_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 24) . '<b>' . esc_html($m['home']['name']) . '</b>' . bznh_form($t['home']['form']) . '</span>'
        . '<span>' . bznh_form($t['away']['form']) . '<b>' . esc_html($m['away']['name']) . '</b>' . bznh_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 24) . '</span></div><ul class="bznh-scores">';
    foreach ($lines as [$label, $h, $a]) {
        $total = (float) $h + (float) $a;
        $html .= sprintf(
            '<li><span class="bznh-scores-v">%s</span><span class="bznh-scores-lettering">%s</span><span class="bznh-scores-v">%s</span>%s</li>',
            esc_html($t['home']['n'] ? (string) $h : '—'),
            esc_html($label),
            esc_html($t['away']['n'] ? (string) $a : '—'),
            $t['home']['n'] && $t['away']['n'] ? sprintf('<span class="bznh-scores-ledge" style="--bznh-h:%d%%"><i></i><i></i></span>', $total > 0 ? round((float) $h / $total * 100) : 50) : ''
        );
    }
    $html .= '</ul>';
    if ($lists) {
        $html .= '<div class="bznh-earliers">' . bznh_match_team_recent_html($d, 'home') . bznh_match_team_recent_html($d, 'away') . '</div>';
    }
    return $html;
}
