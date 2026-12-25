<?php
defined('ABSPATH') || exit;

function svts_part_match_tabs(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$hash ??= true;
$is_live = $m['state'] === 'live';
$fmt_val = static fn ($v) => $v === '' || $v === null ? '0' : (string) $v;
$pct = static function ($h, $a) {
    $h = (float) $h;
    $a = (float) $a;
    return $h + $a > 0 ? round($h / ($h + $a) * 100) : 50;
};

$tabs = [
    'dien-bien' => ['Diễn biến', true],
    'thong-ke' => ['Thống kê', (bool) $d['stats']],
    'doi-hinh' => ['Đội hình', (bool) $d['lineups']],
    'doi-dau' => ['Đối đầu', $d['h2h'] || $d['context']['home']['recent'] || $d['context']['away']['recent']],
    'bxh' => ['BXH', (bool) $d['standings']],
    'keo' => ['Tỷ lệ kèo', (bool) $d['odds']],
];
?>
<div class="m7-tabs" data-tabs<?php echo $hash ? ' data-tabs-hash' : ''; ?>>
    <div class="m7-tabs-list m7-scroll-x" role="tablist">
        <?php $first = true;
        foreach ($tabs as $key => [$label, $has]) : ?>
            <button type="button" role="tab" data-tab="<?php echo esc_attr($key); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"<?php echo $has ? '' : ' disabled aria-disabled="true" title="Chưa có dữ liệu"'; ?>><?php echo esc_html($label); ?></button>
        <?php $first = false;
        endforeach; ?>
    </div>

    <div data-panel="dien-bien" data-swap="events"<?php echo $is_live ? ' data-refresh="45"' : ''; ?>>
        <section class="m7-card m7-panel">
            <?php if ($d['events']) : ?>
                <ol class="m7-timeline">
                    <?php foreach ($d['events'] as $e) : ?>
                        <li class="m7-timeline-item m7-is-<?php echo esc_attr($e['side']); ?>">
                            <span class="m7-timeline-min"><?php echo esc_html($e['el'] . ($e['ex'] ? '+' . $e['ex'] : '') . "'"); ?></span>
                            <span class="m7-timeline-body">
                                <span class="m7-ev m7-ev-<?php echo esc_attr($e['kind']); ?>" title="<?php echo esc_attr($e['text']); ?>"></span>
                                <span>
                                    <?php if ($e['kind'] === 'sub') : ?>
                                        <b class="m7-in">↑ <?php echo esc_html($e['an']); ?></b>
                                        <small class="m7-out">↓ <?php echo esc_html($e['pn']); ?></small>
                                    <?php else : ?>
                                        <b><?php echo esc_html($e['pn']); ?></b>
                                        <small><?php echo esc_html($e['text'] . ($e['an'] && $e['kind'] === 'goal' ? ' · Kiến tạo: ' . $e['an'] : '')); ?></small>
                                    <?php endif; ?>
                                </span>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php else :
                svts_empty($m['state'] === 'upcoming' ? 'Trận đấu chưa diễn ra. Diễn biến sẽ được cập nhật trực tiếp khi bóng lăn.' : 'Chưa có dữ liệu diễn biến.', '⏱');
            endif; ?>
        </section>

        <?php if ($d['prediction']) :
            $p = $d['prediction']; ?>
            <section class="m7-card m7-panel">
                <h2 class="m7-panel-title">Dự đoán</h2>
                <div class="m7-predict">
                    <?php foreach (['Thắng ' . $m['home']['name'], 'Hòa', 'Thắng ' . $m['away']['name']] as $i => $label) : ?>
                        <div class="m7-predict-item">
                            <b><?php echo esc_html($p['percent'][$i] ?? '0%'); ?></b>
                            <span class="m7-bar"><i style="--w:<?php echo (int) ($p['percent'][$i] ?? 0); ?>%"></i></span>
                            <small><?php echo esc_html($label); ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (!empty($p['advice'])) : ?>
                    <p class="m7-predict-advice"><?php echo esc_html(strtr($p['advice'], ['Double chance' => 'Cơ hội kép', 'Winner' => 'Thắng', ' or draw' => ' hoặc hòa', 'draw or ' => 'hòa hoặc ', 'Combo' => 'Kết hợp'])); ?></p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>

    <?php if ($tabs['thong-ke'][1]) : ?>
        <div data-panel="thong-ke" hidden data-swap="stats"<?php echo $is_live ? ' data-refresh="45"' : ''; ?>>
            <section class="m7-card m7-panel">
                <div class="m7-statshead">
                    <?php echo svts_team_logo($m['home'], 28); ?><span>Thống kê trận đấu</span><?php echo svts_team_logo($m['away'], 28); ?>
                </div>
                <?php foreach ($d['stats'] as $st) :
                    $h = (float) str_replace('%', '', (string) $st['home']);
                    $a = (float) str_replace('%', '', (string) $st['away']);
                    $w = $pct($h, $a); ?>
                    <div class="m7-stat">
                        <div class="m7-stat-row">
                            <b class="<?php echo $h > $a ? 'm7-is-lead' : ''; ?>"><?php echo esc_html($fmt_val($st['home'])); ?></b>
                            <span><?php echo esc_html(svts_stat_label($st['type'])); ?></span>
                            <b class="<?php echo $a > $h ? 'm7-is-lead' : ''; ?>"><?php echo esc_html($fmt_val($st['away'])); ?></b>
                        </div>
                        <div class="m7-stat-bar"><i class="m7-is-home" style="--w:<?php echo (int) $w; ?>%"></i><i class="m7-is-away" style="--w:<?php echo 100 - (int) $w; ?>%"></i></div>
                    </div>
                <?php endforeach; ?>
            </section>
        </div>
    <?php endif; ?>

    <?php if ($tabs['doi-hinh'][1]) :
        $lu = $d['lineups']; ?>
        <div data-panel="doi-hinh" hidden>
            <section class="m7-card m7-panel">
                <div class="m7-pitch">
                    <?php foreach (['home', 'away'] as $side) : ?>
                        <div class="m7-pitch-half m7-is-<?php echo $side; ?>">
                            <div class="m7-pitch-label"><?php echo svts_team_logo($m[$side], 20); ?><b><?php echo esc_html($m[$side]['name']); ?></b><span><?php echo esc_html($lu[$side]['formation']); ?></span></div>
                            <?php foreach ($lu[$side]['rows'] as $row) : ?>
                                <div class="m7-pitch-line">
                                    <?php foreach ($row as $p) : ?>
                                        <span class="m7-player">
                                            <span class="m7-player-num"><?php echo esc_html($p['num']); ?><?php if ($p['rating']) : ?><em class="<?php echo (float) $p['rating'] >= 7 ? 'm7-is-good' : ''; ?>"><?php echo esc_html($p['rating']); ?></em><?php endif; ?></span>
                                            <span class="m7-player-name"><?php echo esc_html($p['name']); ?></span>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="m7-bench">
                    <?php foreach (['home', 'away'] as $side) : ?>
                        <div>
                            <h3><?php echo esc_html($m[$side]['name']); ?></h3>
                            <p class="m7-coach"><?php echo svts_logo(svts_img('coachs', $lu[$side]['coach_id']), $lu[$side]['coach_name'], 28, 'm7-logo-player'); ?> HLV: <b><?php echo esc_html($lu[$side]['coach_name']); ?></b></p>
                            <ul>
                                <?php foreach ($lu[$side]['subs'] as $p) : ?>
                                    <li><span class="m7-bench-num"><?php echo esc_html($p['num']); ?></span><?php echo esc_html($p['name']); ?><small><?php echo esc_html($p['pos']); ?></small></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    <?php endif; ?>

    <?php if ($tabs['doi-dau'][1]) : ?>
        <div data-panel="doi-dau" hidden>
            <?php if ($d['h2h']) :
                $wins = ['home' => 0, 'draw' => 0, 'away' => 0];
                foreach ($d['h2h'] as $x) {
                    if (!$x['has_score']) {
                        continue;
                    }
                    $diff = (int) $x['gh'] - (int) $x['ga'];
                    $home_side = (int) $x['home']['id'] === (int) $m['home']['id'];
                    $wins[$diff === 0 ? 'draw' : (($diff > 0) === $home_side ? 'home' : 'away')]++;
                } ?>
                <section class="m7-card m7-panel">
                    <h2 class="m7-panel-title">Lịch sử đối đầu</h2>
                    <div class="m7-h2hsum">
                        <div><b><?php echo $wins['home']; ?></b><small><?php echo esc_html($m['home']['name']); ?> thắng</small></div>
                        <div><b><?php echo $wins['draw']; ?></b><small>Hòa</small></div>
                        <div><b><?php echo $wins['away']; ?></b><small><?php echo esc_html($m['away']['name']); ?> thắng</small></div>
                    </div>
                    <div class="m7-league-body">
                        <?php foreach (array_slice($d['h2h'], 0, 10) as $x) {
                            svts_part('match-row', ['m' => $x, 'show_date' => true]);
                        } ?>
                    </div>
                </section>
            <?php endif; ?>
            <div class="m7-split">
                <?php foreach (['home', 'away'] as $side) :
                    $c = $d['context'][$side];
                    if (!$c['recent']) {
                        continue;
                    } ?>
                    <section class="m7-card m7-panel">
                        <header class="m7-panel-head">
                            <h2><?php echo svts_team_logo($m[$side], 22); ?> Phong độ <?php echo esc_html($m[$side]['name']); ?></h2>
                            <?php if ($c['form']) : ?>
                                <span class="m7-form"><?php foreach (str_split($c['form']) as $f) : ?><i class="m7-f-<?php echo esc_attr(strtolower($f)); ?>"><?php echo esc_html(['W' => 'T', 'D' => 'H', 'L' => 'B'][$f] ?? $f); ?></i><?php endforeach; ?></span>
                            <?php endif; ?>
                        </header>
                        <div class="m7-league-body">
                            <?php foreach ($c['recent'] as $x) {
                                svts_part('match-row', ['m' => $x, 'show_date' => true]);
                            } ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($tabs['bxh'][1]) : ?>
        <div data-panel="bxh" hidden>
            <section class="m7-card m7-panel">
                <?php svts_part('standings-table', ['groups' => $d['standings'], 'highlight' => [$m['home']['id'], $m['away']['id']]]); ?>
                <a class="m7-more" href="<?php echo esc_url(svts_url_league($league, 'standings')); ?>">BXH <?php echo esc_html(svts_league_name($league)); ?> đầy đủ →</a>
            </section>
        </div>
    <?php endif; ?>

    <?php if ($tabs['keo'][1]) :
        $o = $d['odds']; ?>
        <div data-panel="keo" hidden>
            <?php svts_part('match-odds', ['o' => $o, 'm' => $m]); ?>
        </div>
    <?php endif; ?>
</div>
<?php
}

function svts_part_match_odds(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$books = $o['books'] ?: [['id' => 0, 'name' => $o['bookmaker'] ?: 'Nguồn giá', 'now' => $o['now'], 'open' => $o['open']]];

$sets = [
    'Cả trận' => [
        ['1X2', 'mw', ['home' => '1', 'draw' => 'X', 'away' => '2'], null],
        ['HDP', 'ah', ['home' => 'Chủ', 'away' => 'Khách'], 'line'],
        ['T/X', 'ou', ['over' => 'T', 'under' => 'X'], 'line'],
        ['L/C', 'oe', ['odd' => 'L', 'even' => 'C'], null],
        ['GG/NG', 'btts', ['yes' => 'GG', 'no' => 'NG'], null],
    ],
    'Hiệp 1' => [
        ['1X2', 'h1_mw', ['home' => '1', 'draw' => 'X', 'away' => '2'], null],
        ['HDP', 'h1_ah', ['home' => 'Chủ', 'away' => 'Khách'], 'line'],
        ['T/X', 'h1_ou', ['over' => 'T', 'under' => 'X'], 'line'],
        ['L/C', 'h1_oe', ['odd' => 'L', 'even' => 'C'], null],
    ],
];

$best = static function (string $key, string $field, ?string $line_key) use ($books): float {
    $lines = [];
    if ($line_key) {
        foreach ($books as $b) {
            $l = (string) ($b['now'][$key][$line_key] ?? '');
            $lines[$l] = ($lines[$l] ?? 0) + 1;
        }
        arsort($lines);
    }
    $want = $line_key ? (string) array_key_first($lines) : null;
    $max = 0.0;
    foreach ($books as $b) {
        $mk = $b['now'][$key] ?? [];
        if ($line_key && (string) ($mk[$line_key] ?? '') !== $want) {
            continue;
        }
        $max = max($max, (float) ($mk[$field] ?? 0));
    }
    return $max;
};

$td = static function ($now, $open, bool $is_best, bool $compare): string {
    $v = svts_num($now);
    $cls = $v === '' ? 'm7-is-na' : '';
    if ($compare && $v !== '' && is_numeric($open) && (float) $open != (float) $now) {
        $cls .= (float) $now > (float) $open ? ' m7-is-up' : ' m7-is-down';
    }
    if ($is_best && $v !== '') {
        $cls .= ' m7-is-best';
    }
    return '<td class="' . trim($cls) . '">' . esc_html($v ?: '–') . '</td>';
};
$line_td = static function ($line, bool $signed, $open = null): string {
    $dir = is_numeric($line) && is_numeric($open) && (float) $line !== (float) $open ? ((float) $line > (float) $open ? ' m7-is-up' : ' m7-is-down') : '';
    return '<td class="m7-is-line' . $dir . '">' . esc_html($line === '' || $line === null ? '–' : svts_line($line, $signed)) . '</td>';
};
?>
<?php foreach ($sets as $title => $markets) :
    $has = false;
    foreach ($books as $b) {
        foreach ($markets as $mk) {
            $has = $has || array_filter((array) ($b['now'][$mk[1]] ?? []), 'strlen');
        }
    }
    if (!$has) {
        continue;
    }
    $bests = [];
    foreach ($markets as [$label, $key, $cols, $lk]) {
        foreach ($cols as $field => $code) {
            $bests["$key.$field"] = $best($key, $field, $lk);
        }
    } ?>
    <section class="m7-card m7-panel">
        <header class="m7-panel-head">
            <h2><?php echo empty($o['live']) ? 'So sánh nguồn giá' : 'Kèo trực tiếp'; ?> · <?php echo esc_html($title); ?><?php echo svts_tip(svts_odds_legend() . '<br>Ô nền xanh: giá tốt nhất giữa các nguồn (cùng mức kèo).<br>Dòng nhỏ bên dưới mỗi nguồn: giá mở cửa.', 'Chú thích'); ?></h2>
        </header>
        <div class="m7-booktbl-wrap">
            <table class="m7-booktbl">
                <thead>
                    <tr>
                        <th rowspan="2" class="m7-is-book">Nguồn</th>
                        <?php foreach ($markets as [$label, $key, $cols, $lk]) : ?>
                            <th colspan="<?php echo count($cols) + ($lk ? 1 : 0); ?>" class="m7-is-group"><?php echo esc_html($label); ?></th>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <?php foreach ($markets as [$label, $key, $cols, $lk]) : ?>
                            <?php if ($lk) : ?><th class="m7-is-group-start">Kèo</th><?php endif; ?>
                            <?php $first = !$lk;
                            foreach ($cols as $code) : ?>
                                <th<?php echo $first ? ' class="m7-is-group-start"' : ''; ?>><?php echo esc_html($code); ?></th>
                            <?php $first = false;
                            endforeach; ?>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $b) :
                        foreach (['now', 'open'] as $row) :
                            if ($row === 'open' && !$b['open']) {
                                continue;
                            }
                            $data = $b[$row]; ?>
                            <tr class="m7-is-<?php echo $row; ?>">
                                <th class="m7-is-book"><?php echo $row === 'now' ? esc_html($b['name']) : '<small>Mở cửa</small>'; ?></th>
                                <?php foreach ($markets as [$label, $key, $cols, $lk]) :
                                    $mk = (array) ($data[$key] ?? []);
                                    $op = (array) ($b['open'][$key] ?? []);
                                    $same_line = !$lk || (string) ($mk[$lk] ?? '') === (string) ($op[$lk] ?? '');
                                    if ($lk) {
                                        echo $line_td($mk[$lk] ?? '', $key === 'ah' || $key === 'h1_ah', $row === 'now' ? $op[$lk] ?? null : null);
                                    }
                                    foreach ($cols as $field => $code) {
                                        echo $td($mk[$field] ?? '', $op[$field] ?? null,
                                            $row === 'now' && count($books) > 1 && (float) ($mk[$field] ?? 0) > 0 && (float) $mk[$field] === $bests["$key.$field"],
                                            $row === 'now' && $same_line);
                                    }
                                endforeach; ?>
                            </tr>
                        <?php endforeach;
                    endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endforeach; ?>

<?php if ($o['cs']) :
    $cs = ['home' => [], 'draw' => [], 'away' => []];
    foreach ($o['cs'] as [$score, $price]) {
        [$h, $a] = array_map('intval', explode(':', (string) $score) + [0, 0]);
        $cs[$h > $a ? 'home' : ($h === $a ? 'draw' : 'away')][] = [$h . '-' . $a, $price, $o['cs_open'][$score] ?? null];
    }
    foreach ($cs as &$list) {
        usort($list, static fn ($x, $y) => (float) $x[1] <=> (float) $y[1]);
    }
    unset($list); ?>
    <section class="m7-card m7-panel">
        <header class="m7-panel-head"><h2>Tỷ số chính xác<?php echo svts_tip('Giá theo ' . esc_html($o['bookmaker'] ?: 'nguồn chính') . ', xếp từ thấp đến cao trong mỗi cột.'); ?></h2></header>
        <div class="m7-csgrid">
            <?php foreach (['home' => $m['home']['name'] . ' thắng', 'draw' => 'Hòa', 'away' => $m['away']['name'] . ' thắng'] as $side => $label) : ?>
                <div>
                    <h3><?php echo esc_html($label); ?></h3>
                    <ul>
                        <?php foreach (array_slice($cs[$side], 0, 12) as [$score, $price, $was]) : ?>
                            <li><b><?php echo esc_html($score); ?></b><?php echo svts_odd(svts_num($price), $was); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<?php
}
