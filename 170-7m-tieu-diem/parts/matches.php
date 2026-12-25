<?php
defined('ABSPATH') || exit;

function svtd_part_match_list(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$filter ??= 'all';
$lm ??= [];
$scores_day ??= '';
?>
<div class="m7-matchlist" data-matchlist data-show="<?php echo esc_attr($filter); ?>"<?php echo $scores_day ? svtd_attr(['data-scores' => $scores_day]) : ''; ?>>
    <?php if (!$groups) {
        svtd_empty($empty ?? 'Chưa có dữ liệu trận đấu.');
    }
    foreach ($groups as $i => $group) {
        svtd_part('league-group', ['group' => $group, 'lm' => $lm]);
    } ?>
    <div class="m7-empty m7-empty-filter" hidden data-filter-empty>
        <span class="m7-empty-icon" aria-hidden="true">🔍</span>
        <p>Không có trận nào khớp bộ lọc.</p>
    </div>
</div>
<?php
}

function svtd_part_league_group(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$league = $group['league'];
$lm ??= [];
$collapsed ??= false;
$name = svtd_league_name($league);
$country = svtd_country_name($league);
$cap = (string) ($lm[$league['id']]['cap'] ?? '');
?>
<section class="m7-card m7-league<?php echo $collapsed ? ' m7-is-collapsed' : ''; ?>" data-league data-search="<?php echo esc_attr(strtolower(remove_accents("$name $country " . ($league['name'] ?? '')))); ?>">
    <header class="m7-league-head">
        <button class="m7-league-toggle" type="button" data-collapse aria-expanded="<?php echo $collapsed ? 'false' : 'true'; ?>">
            <?php echo !empty($league['flag']) ? svtd_flag($league['flag'], 18, (string) ($league['country'] ?? '')) : svtd_league_logo($league, 18); ?>
            <span class="m7-league-name">
                <?php if ($country) : ?><small><?php echo esc_html($country); ?></small><?php endif; ?>
                <b><?php echo esc_html($name); ?></b>
            </span>
            <span class="m7-league-count"><?php echo count($group['matches']); ?></span>
        </button>
        <span class="m7-league-links">
            <?php if (isset(svtd_standings_catalog()[$league['id']]) && (!$cap || str_contains($cap, 'B'))) : ?>
                <a href="<?php echo esc_url(svtd_url_league($league, 'standings')); ?>">BXH</a>
            <?php else : ?>
                <span class="m7-is-disabled" title="Chưa có bảng xếp hạng">BXH</span>
            <?php endif; ?>
            <?php if (isset(svtd_league_catalog()[$league['id']])) : ?>
                <a href="<?php echo esc_url(svtd_url_league($league)); ?>" aria-label="Trang giải <?php echo esc_attr($name); ?>"><?php echo svtd_icon('chev'); ?></a>
            <?php else : ?>
                <span class="m7-is-disabled" aria-hidden="true"><?php echo svtd_icon('chev'); ?></span>
            <?php endif; ?>
        </span>
    </header>
    <div class="m7-league-body">
        <?php foreach ($group['matches'] as $m) {
            svtd_part('match-row', ['m' => $m]);
        } ?>
    </div>
</section>
<?php
}

function svtd_part_match_row(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$show_date ??= false;
$tag = $m['detail'] ? 'a' : 'div';
$ht = is_numeric($m['hth']) && $m['state'] !== 'upcoming' ? $m['hth'] . '-' . $m['hta'] : '';
$status = $m['state'] === 'upcoming' && $show_date ? svtd_time($m['ts'], 'd/m') : $m['label'];
$pens = is_numeric($m['pnh']) && is_numeric($m['pna']) ? (int) $m['pnh'] . '-' . (int) $m['pna'] : '';
?>
<<?php echo $tag; ?> class="m7-match m7-is-<?php echo esc_attr($m['state']); ?>"<?php echo svtd_attr([
    'href' => $m['detail'] ? svtd_url_match($m) : null,
    'data-mid' => $m['id'],
    'data-state' => $m['state'],
]); ?>>
    <span class="m7-match-status" data-status>
        <?php if ($show_date && $m['state'] !== 'upcoming') : ?><small><?php echo esc_html(svtd_time($m['ts'], 'd/m/y')); ?></small><?php endif; ?>
        <span data-label><?php echo esc_html($status); ?></span>
        <?php if ($show_date && $m['state'] === 'upcoming') : ?><small><?php echo esc_html(svtd_time($m['ts'])); ?></small><?php endif; ?>
    </span>
    <span class="m7-match-team m7-is-home<?php echo $m['winner'] > 0 ? ' m7-is-win' : ''; ?>">
        <?php echo svtd_team_logo($m['home'], 22); ?>
        <span class="m7-match-name"><?php echo esc_html($m['home']['name']); ?></span>
    </span>
    <span class="m7-match-score<?php echo $m['has_score'] ? '' : ' m7-is-empty'; ?>" data-score>
        <b data-gh><?php echo $m['has_score'] ? (int) $m['gh'] : ''; ?></b>
        <i aria-hidden="true"><?php echo $m['has_score'] ? '-' : 'vs'; ?></i>
        <b data-ga><?php echo $m['has_score'] ? (int) $m['ga'] : ''; ?></b>
    </span>
    <span class="m7-match-team m7-is-away<?php echo $m['winner'] < 0 ? ' m7-is-win' : ''; ?>">
        <?php echo svtd_team_logo($m['away'], 22); ?>
        <span class="m7-match-name"><?php echo esc_html($m['away']['name']); ?></span>
    </span>
    <span class="m7-match-ht" data-ht><?php echo $ht ? 'HT ' . esc_html($ht) : ''; ?><?php echo $pens ? '<em>Pen ' . esc_html($pens) . '</em>' : ''; ?></span>
</<?php echo $tag; ?>>
<?php
}

function svtd_part_match_toolbar(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$default ??= 'all';
$tabs = ['all' => 'Tất cả', 'live' => 'Đang đá', 'upcoming' => 'Sắp đá', 'done' => 'Kết thúc'];
?>
<div class="m7-toolbar">
    <div class="m7-seg" role="tablist" aria-label="Lọc trận đấu">
        <?php foreach ($tabs as $key => $label) : ?>
            <button type="button" role="tab" class="m7-seg-btn<?php echo $key === $default ? ' m7-is-active' : ''; ?>" data-filter="<?php echo esc_attr($key); ?>"
                aria-selected="<?php echo $key === $default ? 'true' : 'false'; ?>"<?php echo $key !== 'all' && $key !== $default && empty($count[$key]) ? ' disabled' : ''; ?>>
                <?php if ($key === 'live') : ?><span class="m7-dot"></span><?php endif; ?>
                <?php echo esc_html($label); ?>
                <span class="m7-seg-n"><?php echo (int) ($count[$key] ?? 0); ?></span>
            </button>
        <?php endforeach; ?>
    </div>
    <label class="m7-search">
        <?php echo svtd_icon('search'); ?>
        <input type="search" placeholder="Tìm giải, quốc gia…" data-league-search aria-label="Tìm giải đấu">
    </label>
</div>
<?php
}

function svtd_part_day_strip(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$today = svtd_day();
$range = isset($from, $to);
$names = [svtd_day(-1) => 'Hôm qua', $today => 'Hôm nay', svtd_day(1) => 'Ngày mai'];
$diff = static fn (string $a, string $b): int => (int) round((strtotime($a . ' 12:00') - strtotime($b . ' 12:00')) / DAY_IN_SECONDS);
$len = $range ? $to - $from + 1 : 7;
if ($range) {
    $start = svtd_day($from);
    $prev = $next = '';
} elseif ($route === 'results') {
    $back = max(0, $diff($today, $day));
    $end = $day > $today ? $day : svtd_day(-7 * intdiv($back, 7));
    $start = svtd_day(-6, $end);
    $prev = svtd_day(-7, $end);
    $next = $end < $today ? min($today, svtd_day(7, $end)) : '';
} else {
    $start = $day < $today ? $day : svtd_day(7 * intdiv($diff($day, $today), 7));
    $prev = $start > $today ? max($today, svtd_day(-7, $start)) : '';
    $next = svtd_day(7, $start);
}
$link = static fn ($d) => $d && svtd_day_count($route, $d) ? svtd_url($route, $d === $today ? '' : $d) : '';
?>
<nav class="m7-days<?php echo $range ? ' m7-is-range' : ''; ?>" aria-label="Chọn ngày" style="--n:<?php echo (int) $len; ?>">
    <?php if ($range) : elseif ($url = $link($prev)) : ?>
        <a class="m7-days-nav" href="<?php echo esc_url($url); ?>" aria-label="7 ngày trước"><?php echo svtd_icon('chev-l'); ?></a>
    <?php else : ?>
        <span class="m7-days-nav m7-is-disabled" aria-hidden="true"><?php echo svtd_icon('chev-l'); ?></span>
    <?php endif; ?>
    <div class="m7-days-list">
        <?php for ($i = 0; $i < $len; $i++) :
            $d = svtd_day($i, $start);
            $active = $d === $day;
            $url = $active ? svtd_url($route, $d === $today ? '' : $d) : $link($d);
            $class = 'm7-days-item' . ($active ? ' m7-is-active' : '') . ($d === $today ? ' m7-is-today' : '') . ($url ? '' : ' m7-is-disabled');
            $inner = '<small>' . esc_html($names[$d] ?? svtd_weekday($d)) . '</small><b>' . esc_html(svtd_dm($d)) . '</b>';
            if ($url) : ?>
                <a class="<?php echo esc_attr($class); ?>" href="<?php echo esc_url($url); ?>"<?php echo $active ? ' aria-current="date"' : ''; ?>><?php echo $inner; ?></a>
            <?php else : ?>
                <span class="<?php echo esc_attr($class); ?>" aria-disabled="true" title="Chưa có dữ liệu"><?php echo $inner; ?></span>
            <?php endif;
        endfor; ?>
    </div>
    <?php if ($range) : elseif ($url = $link($next)) : ?>
        <a class="m7-days-nav" href="<?php echo esc_url($url); ?>" aria-label="7 ngày sau"><?php echo svtd_icon('chev'); ?></a>
    <?php else : ?>
        <span class="m7-days-nav m7-is-disabled" aria-hidden="true"><?php echo svtd_icon('chev'); ?></span>
    <?php endif; ?>
</nav>
<?php
}

function svtd_part_odds_group(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$league = $group['league'];
$full ??= false;

$o = static function ($price, string $label = '', $open = null, array $line = []): string {
    $price = svtd_num($price);
    $class = $price === '' ? ' m7-is-na' : '';
    $title = '';
    if ($price !== '' && is_numeric($open) && (float) $open != (float) $price) {
        $class .= (float) $price > (float) $open ? ' m7-is-up' : ' m7-is-down';
        $title = ' title="Mở cửa: ' . esc_attr(svtd_num($open)) . '"';
    }
    if ($line) {
        $class .= ' m7-is-line-' . $line[0];
        $title = ' title="Kèo mở cửa: ' . esc_attr($line[1]) . '"';
    }
    return sprintf('<span class="m7-o%s"%s><i>%s</i><b>%s</b></span>', $class, $title, esc_html($label), esc_html($price ?: '–'));
};
$shift = static fn (float $now, float $was, bool $signed): array => $now === $was ? [] : [$now > $was ? 'up' : 'down', svtd_line($was, $signed)];
$gap = '<span class="m7-o m7-is-gap"></span>';

$ah = static function (array $m, array $op) use ($o, $gap, $shift): string {
    $line = is_numeric($m['line'] ?? null) ? (float) $m['line'] : null;
    $moved = $line !== null && is_numeric($op['line'] ?? null) && (float) $op['line'] !== $line;
    $po = $moved ? [] : $op;
    $was = $moved ? (float) $op['line'] : $line;
    return $o($m['home'] ?? '', $line === null ? '' : svtd_line($line, true), $po['home'] ?? null, $moved ? $shift($line, $was, true) : [])
        . $o($m['away'] ?? '', $line === null ? '' : svtd_line(-$line, true), $po['away'] ?? null, $moved ? $shift(-$line, -$was, true) : []) . $gap;
};
$ou = static function (array $m, array $op) use ($o, $gap, $shift): string {
    $has = isset($m['line']) && $m['line'] !== '';
    $po = $has && (string) ($op['line'] ?? '') === (string) $m['line'] ? $op : [];
    $moved = $has && is_numeric($m['line']) && is_numeric($op['line'] ?? null) ? $shift((float) $m['line'], (float) $op['line'], false) : [];
    return $o($m['over'] ?? '', $has ? 'T ' . svtd_line($m['line']) : '', $po['over'] ?? null, $moved) . $o($m['under'] ?? '', $has ? 'X' : '', $po['under'] ?? null) . $gap;
};
$mw = static fn (array $m, array $op) => $o($m['home'] ?? '', '1', $op['home'] ?? null) . $o($m['away'] ?? '', '2', $op['away'] ?? null) . $o($m['draw'] ?? '', 'X', $op['draw'] ?? null);
$oe = static fn (array $m, array $op) => $o($m['odd'] ?? '', 'L', $op['odd'] ?? null) . $o($m['even'] ?? '', 'C', $op['even'] ?? null) . $gap;
$bt = static fn (array $m, array $op) => $o($m['yes'] ?? '', 'GG', $op['yes'] ?? null) . $o($m['no'] ?? '', 'NG', $op['no'] ?? null) . $gap;
?>
<section class="m7-card m7-league m7-oddsgroup" data-league data-search="<?php echo esc_attr(strtolower(remove_accents(svtd_league_name($league) . ' ' . svtd_country_name($league)))); ?>">
    <header class="m7-league-head">
        <button class="m7-league-toggle" type="button" data-collapse aria-expanded="true">
            <?php echo !empty($league['flag']) ? svtd_flag($league['flag'], 18, (string) ($league['country'] ?? '')) : svtd_league_logo($league, 18); ?>
            <span class="m7-league-name">
                <small><?php echo esc_html(svtd_country_name($league)); ?></small>
                <b><?php echo esc_html(svtd_league_name($league)); ?></b>
            </span>
            <span class="m7-league-count"><?php echo count($group['matches']); ?></span>
        </button>
    </header>
    <div class="m7-league-body m7-oddtbl-wrap">
        <table class="m7-oddtbl<?php echo $full ? ' m7-is-full' : ''; ?>">
            <thead>
                <tr class="m7-oddtbl-group">
                    <th class="m7-is-time" rowspan="2">Giờ</th>
                    <th class="m7-is-teams" rowspan="2">Trận đấu<?php echo svtd_tip(svtd_odds_legend(), 'Chú thích mã kèo'); ?></th>
                    <th colspan="<?php echo $full ? 5 : 3; ?>">Cả trận</th>
                    <?php if ($full) : ?><th colspan="3" class="m7-is-h1">Hiệp 1</th><?php endif; ?>
                </tr>
                <tr>
                    <th title="Kèo châu Á: “-” đội chấp, “+” đội được chấp">HDP</th><th title="Tài (T) / Xỉu (X)">T/X</th><th title="1 = Chủ thắng · X = Hòa · 2 = Khách thắng">1X2</th>
                    <?php if ($full) : ?><th title="Lẻ (L) / Chẵn (C) tổng bàn thắng">L/C</th><th title="Hai đội cùng ghi bàn: GG = Có · NG = Không">GG/NG</th><th class="m7-is-h1" title="Kèo châu Á hiệp 1">HDP</th><th title="Tài/Xỉu hiệp 1">T/X</th><th title="1X2 hiệp 1">1X2</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($group['matches'] as $m) :
                    $odds = $m['odds'];
                    $op = $m['open'] ?? [];
                    $get = static fn ($k) => (array) ($op[$k] ?? []);
                    $p = $odds['mw'];
                    $fav = is_numeric($p['home'] ?? null) && is_numeric($p['away'] ?? null) && $p['home'] != $p['away']
                        ? ((float) $p['home'] < (float) $p['away'] ? 'h' : 'a') : ''; ?>
                    <tr class="m7-is-<?php echo esc_attr($m['state']); ?><?php echo !empty($m['blocked']) ? ' m7-is-blocked' : ''; ?>" data-mid="<?php echo (int) $m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
                        <td class="m7-is-time">
                            <span data-label><?php echo esc_html($m['label']); ?></span>
                            <?php if ($m['has_score']) : ?><b class="m7-oddtbl-score"><?php echo (int) $m['gh'] . '-' . (int) $m['ga']; ?></b><?php endif; ?>
                        </td>
                        <td class="m7-is-teams">
                            <?php $tag = ($m['detail'] ?? true) ? 'a' : 'span'; ?>
                            <<?php echo $tag; ?> class="m7-oddtbl-teams"<?php echo $tag === 'a' ? ' href="' . esc_url(svtd_url_match($m)) . '"' : ''; ?>>
                                <span class="<?php echo $fav === 'h' ? 'm7-is-fav' : ''; ?>"><?php echo svtd_team_logo($m['home'], 16); ?><em><?php echo esc_html($m['home']['name']); ?></em></span>
                                <span class="<?php echo $fav === 'a' ? 'm7-is-fav' : ''; ?>"><?php echo svtd_team_logo($m['away'], 16); ?><em><?php echo esc_html($m['away']['name']); ?></em></span>
                                <span class="m7-oddtbl-draw">Hòa</span>
                            </<?php echo $tag; ?>>
                        </td>
                        <td><?php echo $ah($odds['ah'], $get('ah')); ?></td>
                        <td><?php echo $ou($odds['ou'], $get('ou')); ?></td>
                        <td><?php echo $mw($odds['mw'], $get('mw')); ?></td>
                        <?php if ($full) : ?>
                            <td><?php echo $oe($odds['oe'], $get('oe')); ?></td>
                            <td><?php echo $bt($odds['btts'], $get('btts')); ?></td>
                            <td class="m7-is-h1"><?php echo $ah($odds['h1_ah'], $get('h1_ah')); ?></td>
                            <td><?php echo $ou($odds['h1_ou'], $get('h1_ou')); ?></td>
                            <td><?php echo $mw($odds['h1_mw'], $get('h1_mw')); ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
}

function svtd_part_side_widgets(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$side = svtd_feed_sidebar();
if (!$side) {
    return;
}
$only ??= ['results', 'upcoming', 'standings'];
$s = $side['schema'];
$names = [];
foreach ((array) $side['leagues'] as $id => $row) {
    $names[$id] = $row[1] ?? '';
}
$mini = static function (array $r, bool $score) use ($names) {
    ?>
    <li class="m7-mini">
        <span class="m7-mini-time"><?php echo esc_html($score ? svtd_time($r['ts'], 'd/m') : $r['tm']); ?></span>
        <span class="m7-mini-teams">
            <span><?php echo svtd_logo(svtd_img('teams', $r['hl']), $r['h'], 16); ?><?php echo esc_html($r['h']); ?></span>
            <span><?php echo svtd_logo(svtd_img('teams', $r['al']), $r['a'], 16); ?><?php echo esc_html($r['a']); ?></span>
        </span>
        <span class="m7-mini-score">
            <?php if ($score) : ?><b><?php echo (int) $r['gh']; ?></b><b><?php echo (int) $r['ga']; ?></b>
            <?php else : ?><small><?php echo esc_html($names[$r['lid']] ?? ''); ?></small><?php endif; ?>
        </span>
    </li>
    <?php
};
?>
<?php if (in_array('results', $only, true) && !empty($side['kq'])) : ?>
    <section class="m7-card m7-widget">
        <header class="m7-widget-head"><h2>Kết quả mới</h2><a href="<?php echo esc_url(svtd_url('results')); ?>">Tất cả</a></header>
        <ul class="m7-mini-list">
            <?php foreach (array_slice(svtd_rows($s['kq'], $side['kq']), 0, 8) as $r) {
                $mini($r, true);
            } ?>
        </ul>
    </section>
<?php endif; ?>

<?php if (in_array('upcoming', $only, true) && !empty($side['ltd'])) : ?>
    <section class="m7-card m7-widget">
        <header class="m7-widget-head"><h2>Sắp diễn ra</h2><a href="<?php echo esc_url(svtd_url('fixtures')); ?>">Lịch đấu</a></header>
        <ul class="m7-mini-list">
            <?php $rows = svtd_rows($s['ltd'], $side['ltd']);
            usort($rows, static fn ($a, $b) => $a['ts'] <=> $b['ts']);
            foreach (array_slice($rows, 0, 8) as $r) {
                $mini($r, false);
            } ?>
        </ul>
    </section>
<?php endif; ?>

<?php if (in_array('standings', $only, true) && !empty($side['bxh'])) :
    $tables = [];
    foreach (svtd_rows($s['bxh'], $side['bxh']) as $r) {
        $tables[$r['lid']][] = $r;
    }
    $tabs = array_values(array_intersect([39, 140, 135, 78, 61, 340], array_keys($tables)));
    if ($tabs) : ?>
        <section class="m7-card m7-widget" data-tabs>
            <header class="m7-widget-head"><h2>Bảng xếp hạng</h2><a href="<?php echo esc_url(svtd_url('standings')); ?>">Tất cả</a></header>
            <div class="m7-pills m7-scroll-x" role="tablist">
                <?php foreach ($tabs as $i => $lid) : ?>
                    <button type="button" role="tab" class="m7-pill" data-tab="bxh-<?php echo (int) $lid; ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>">
                        <?php echo esc_html(SVTD_TOP_LEAGUES[$lid] ?? $names[$lid] ?? $lid); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <?php foreach ($tabs as $i => $lid) : ?>
                <div data-panel="bxh-<?php echo (int) $lid; ?>"<?php echo $i ? ' hidden' : ''; ?>>
                    <table class="m7-table m7-is-mini">
                        <thead><tr><th class="m7-is-rank">#</th><th class="m7-is-team">Đội</th><th>ST</th><th>HS</th><th class="m7-is-pts">Đ</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($tables[$lid], 0, 20) as $r) : ?>
                                <tr>
                                    <td class="m7-is-rank"><span class="m7-rank"><?php echo (int) $r['rk']; ?></span></td>
                                    <td class="m7-is-team"><?php echo svtd_logo(svtd_img('teams', $r['logo']), $r['team'], 18); ?><span><?php echo esc_html($r['team']); ?></span></td>
                                    <td><?php echo (int) $r['pl']; ?></td>
                                    <td><?php echo ((int) $r['gd'] > 0 ? '+' : '') . (int) $r['gd']; ?></td>
                                    <td class="m7-is-pts"><b><?php echo (int) $r['pts']; ?></b></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a class="m7-widget-more" href="<?php echo esc_url(svtd_url('standings', svtd_slug($names[$lid] ?? '') . '-' . $lid)); ?>">Xem BXH đầy đủ →</a>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif;
endif; ?>
<?php
}
