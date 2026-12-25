<?php
defined('ABSPATH') || exit;

function svst_view_leagues(): void {

$ctx = svst_ctx();
$total = array_sum(array_map('count', $ctx['countries']));
$standings = svst_standings_catalog();
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <?php svst_page_head('', "$total giải đấu · lịch thi đấu, kết quả, bảng xếp hạng, vua phá lưới", [svst_section_label('leagues') => '']); ?>
        <section class="m7-section">
            <header class="m7-section-head"><h2 class="m7-heading">Giải hàng đầu</h2></header>
            <div class="m7-leaguegrid">
                <?php foreach ($ctx['featured'] as $l) : ?>
                    <div class="m7-card m7-leaguetile">
                        <a class="m7-leaguetile-main" href="<?php echo esc_url(svst_url_league($l)); ?>">
                            <?php echo svst_league_logo($l, 40); ?>
                            <span><b><?php echo esc_html(svst_league_name($l)); ?></b><small><?php echo esc_html(svst_country_name($l)); ?></small></span>
                        </a>
                        <span class="m7-leaguetile-links">
                            <?php if (isset($standings[$l['id']])) : ?>
                                <a href="<?php echo esc_url(svst_url_league($l, 'standings')); ?>">BXH</a>
                            <?php else : ?>
                                <span class="m7-is-disabled">BXH</span>
                            <?php endif; ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php svst_part('league-directory', ['countries' => $ctx['countries'], 'base' => 'leagues']); ?>
    </div>
</main>
<?php
get_footer();
}

function svst_view_league(): void {

$ctx = svst_ctx();
$league = $ctx['league'];
$name = svst_league_name($league);
$rounds = $ctx['rounds'];
$ri = array_search($ctx['round'], $rounds, true);
$st = $ctx['stats'];
$pct = static fn ($n) => $st['sample'] ? round($n * 100 / $st['sample']) : 0;
$num = static fn ($n) => number_format((int) $n, 0, ',', '.');
$surface = ['grass' => 'Cỏ tự nhiên', 'artificial turf' => 'Cỏ nhân tạo', 'hybrid' => 'Cỏ lai'];
$coverage_labels = [
    'fixtures.events' => 'Diễn biến', 'fixtures.lineups' => 'Đội hình', 'fixtures.statistics_fixtures' => 'Thống kê trận',
    'fixtures.statistics_players' => 'Thống kê cầu thủ', 'standings' => 'Bảng xếp hạng', 'top_scorers' => 'Vua phá lưới',
    'top_assists' => 'Kiến tạo', 'top_cards' => 'Thẻ phạt', 'injuries' => 'Chấn thương', 'predictions' => 'Dự đoán', 'odds' => 'Tỷ lệ kèo',
];
$covered = [];
foreach ($coverage_labels as $key => $label) {
    $v = $ctx['coverage'];
    foreach (explode('.', $key) as $k) {
        $v = is_array($v) ? ($v[$k] ?? null) : null;
    }
    $covered[$label] = !empty($v);
}
$round_no = (int) preg_replace('/\D+/', '', (string) $ctx['current_round']);
$total_rounds = (int) ($league['total_rounds'] ?? 0);
$tab = 'tong-quan';
$tabs = [
    'tong-quan' => ['Tổng quan', true],
    'lich' => ['Lịch & kết quả', (bool) $rounds],
    'bxh' => ['Bảng xếp hạng', (bool) $ctx['standings']],
    'ghi-ban' => ['Vua phá lưới', (bool) $ctx['scorers']],
    'doi-bong' => ['Đội bóng', (bool) $ctx['clubs']],
];
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <?php svst_page_head('', '', [svst_section_label('leagues') => svst_url('leagues'), $name => '']); ?>
        <?php svst_part('league-head', [
            'league' => $league,
            'season' => $ctx['season'],
            'seasons' => $ctx['seasons'],
            'base' => svst_url_league($league),
            'meta' => trim(svst_country_name($league) . ' · Mùa ' . SVST_API::season((int) $league['id'], (int) $ctx['season'])
                . (!empty($league['start']) ? ' · ' . svst_dm($league['start'], 'd/m/Y') . ' – ' . svst_dm($league['end'], 'd/m/Y') : ''), ' ·'),
            'links' => ['BXH đầy đủ' => isset(svst_standings_catalog()[$league['id']]) ? svst_url_season(svst_url_league($league, 'standings'), $ctx['season'], (int) max(svst_standings_catalog()[$league['id']]['seasons'] ?: [0])) : ''],
        ]); ?>

        <div class="m7-tabs" data-tabs data-tabs-hash>
            <div class="m7-tabs-list m7-scroll-x" role="tablist">
                <?php foreach ($tabs as $key => [$label, $has]) : ?>
                    <button type="button" role="tab" data-tab="<?php echo esc_attr($key); ?>" aria-selected="<?php echo $key === $tab ? 'true' : 'false'; ?>"<?php echo $has ? '' : ' disabled title="Chưa có dữ liệu"'; ?>><?php echo esc_html($label); ?></button>
                <?php endforeach; ?>
            </div>

            <div data-panel="tong-quan"<?php echo $tab === 'tong-quan' ? '' : ' hidden'; ?>>
                <div class="m7-kpis">
                    <div class="m7-kpi"><small>Vòng đấu</small><b><?php echo $round_no ?: '–'; ?><?php if ($total_rounds) : ?><i>/<?php echo $total_rounds; ?></i><?php endif; ?></b>
                        <?php if ($total_rounds && $round_no) : ?><span class="m7-kpi-bar"><span style="--w:<?php echo min(100, round($round_no * 100 / $total_rounds)); ?>%"></span></span><?php endif; ?></div>
                    <div class="m7-kpi"><small>Trận đã đá</small><b><?php echo $num($st['played']); ?><i>/<?php echo $num($st['total']); ?></i></b>
                        <?php if ($st['total']) : ?><span class="m7-kpi-bar"><span style="--w:<?php echo min(100, round($st['played'] * 100 / $st['total'])); ?>%"></span></span><?php endif; ?></div>
                    <div class="m7-kpi"><small>Bàn thắng</small><b><?php echo $num($st['goals']); ?></b><span><?php echo $st['played'] ? number_format($st['goals'] / $st['played'], 2, ',', '') . ' bàn/trận' : '–'; ?></span></div>
                    <div class="m7-kpi"><small>Số đội</small><b><?php echo (int) $st['teams'] ?: '–'; ?></b><span><?php echo esc_html(svst_country_name($league)); ?></span></div>
                    <?php if ($st['sample']) : ?>
                        <div class="m7-kpi m7-kpi-wide">
                            <small>Tỉ lệ kết quả<?php echo svst_tip('Tính trên ' . (int) $st['sample'] . ' trận đã có kết quả của mùa giải.'); ?></small>
                            <div class="m7-resbar">
                                <span class="m7-is-home" style="--f:<?php echo (int) $st['results']['home']; ?>"></span>
                                <span class="m7-is-draw" style="--f:<?php echo (int) $st['results']['draw']; ?>"></span>
                                <span class="m7-is-away" style="--f:<?php echo (int) $st['results']['away']; ?>"></span>
                            </div>
                            <span class="m7-resbar-legend"><i class="m7-is-home">Chủ thắng <?php echo $pct($st['results']['home']); ?>%</i><i class="m7-is-draw">Hòa <?php echo $pct($st['results']['draw']); ?>%</i><i class="m7-is-away">Khách thắng <?php echo $pct($st['results']['away']); ?>%</i></span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="m7-overview">
                    <div class="m7-overview-main">
                        <?php foreach (['recent' => ['Kết quả mới nhất', 'Chưa có trận đã đá.'], 'upcoming' => ['Sắp diễn ra', 'Chưa có lịch thi đấu sắp tới.']] as $key => [$title, $empty]) : ?>
                            <section class="m7-card m7-panel">
                                <header class="m7-panel-head"><h2><?php echo esc_html($title); ?></h2></header>
                                <div class="m7-league-body">
                                    <?php if (!$ctx[$key]) {
                                        svst_empty($empty);
                                    }
                                    foreach ($ctx[$key] as $m) {
                                        svst_part('match-row', ['m' => $m, 'show_date' => true]);
                                    } ?>
                                </div>
                            </section>
                        <?php endforeach; ?>
                    </div>
                    <div class="m7-overview-side">
                        <?php if ($ctx['standings']) : ?>
                            <section class="m7-card m7-widget">
                                <header class="m7-widget-head"><h2>Bảng xếp hạng</h2><button type="button" class="m7-link" data-tab-go="bxh">Đầy đủ</button></header>
                                <?php svst_part('standings-table', ['groups' => array_map(static fn ($g) => ['rows' => array_slice($g['rows'], 0, 8)] + $g, array_slice($ctx['standings'], 0, 1)), 'compact' => true]); ?>
                            </section>
                        <?php endif; ?>
                        <?php if ($ctx['scorers']) : ?>
                            <section class="m7-card m7-widget">
                                <header class="m7-widget-head"><h2>Vua phá lưới</h2><button type="button" class="m7-link" data-tab-go="ghi-ban">Tất cả</button></header>
                                <?php echo svst_scorers_note($ctx); ?>
                                <ol class="m7-toplist">
                                    <?php foreach (array_slice($ctx['scorers'], 0, 5) as $p) : ?>
                                        <li>
                                            <?php echo svst_logo(svst_img('players', $p['photo'] ?: $p['id']), $p['name'], 30, 'm7-logo-player'); ?>
                                            <span><b><?php echo esc_html($p['name']); ?></b><small><?php echo esc_html($p['team_name']); ?></small></span>
                                            <em><?php echo (int) $p['goals']; ?></em>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            </section>
                        <?php endif; ?>
                        <section class="m7-card m7-widget">
                            <header class="m7-widget-head"><h2>Dữ liệu có sẵn</h2></header>
                            <div class="m7-coverage">
                                <?php foreach ($covered as $label => $on) : ?>
                                    <span class="<?php echo $on ? 'm7-is-on' : 'm7-is-disabled'; ?>"><?php echo $on ? '✓' : '–'; ?> <?php echo esc_html($label); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    </div>
                </div>
            </div>

            <div data-panel="lich"<?php echo $tab === 'lich' ? '' : ' hidden'; ?>>
                <?php if ($rounds) : ?>
                    <div class="m7-roundnav" data-rounds="<?php echo esc_attr(wp_json_encode(['lg' => (int) $league['id'], 'season' => (int) $ctx['season'], 'n' => count($rounds), 'current' => $ri === false ? 0 : $ri + 1])); ?>">
                        <a class="m7-icon-btn" href="#vong-<?php echo max(1, (int) $ri); ?>" data-round-step="-1" aria-label="Vòng trước"><?php echo svst_icon('chev-l'); ?></a>
                        <label class="m7-select">
                            <span class="screen-reader-text">Chọn vòng đấu</span>
                            <select data-round-select aria-label="Chọn vòng đấu">
                                <?php foreach ($rounds as $i => $r) : ?>
                                    <option value="<?php echo $i + 1; ?>"<?php selected($r, $ctx['round']); ?>><?php echo esc_html(svst_round_label($r)); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <a class="m7-icon-btn" href="#vong-<?php echo min(count($rounds), (int) $ri + 2); ?>" data-round-step="1" aria-label="Vòng sau"><?php echo svst_icon('chev'); ?></a>
                    </div>
                <?php endif; ?>
                <section class="m7-card m7-league">
                    <div class="m7-league-body" data-round-body>
                        <?php
                        if (!$ctx['matches']) {
                            svst_empty('Chưa có trận đấu trong vòng này.');
                        }
                        foreach ($ctx['matches'] as $m) {
                            svst_part('match-row', ['m' => $m, 'show_date' => true]);
                        } ?>
                    </div>
                </section>
            </div>

            <?php if ($ctx['standings']) : ?>
                <div data-panel="bxh" hidden>
                    <section class="m7-card m7-panel"><?php svst_part('standings-table', ['groups' => $ctx['standings']]); ?></section>
                </div>
            <?php endif; ?>

            <?php if ($ctx['scorers']) : ?>
                <div data-panel="ghi-ban" hidden>
                    <section class="m7-card m7-panel">
                        <header class="m7-panel-head"><h2>Vua phá lưới<?php echo svst_tip('<b>Trận</b> số trận ra sân<br><b>Phút</b> tổng phút thi đấu<br><b>Ph/bàn</b> số phút trung bình để ghi 1 bàn<br><b>KT</b> kiến tạo'); ?></h2></header>
                        <?php echo svst_scorers_note($ctx); ?>
                        <div class="m7-table-wrap">
                            <table class="m7-table m7-scorers">
                                <thead><tr><th class="m7-is-rank">#</th><th class="m7-is-team">Cầu thủ</th><th class="m7-hide-svst m7-is-club">Đội</th><th title="Số trận">Trận</th><th class="m7-hide-svst" title="Số phút thi đấu">Phút</th><th class="m7-hide-svst" title="Số phút / bàn">Ph/bàn</th><th title="Kiến tạo">KT</th><th class="m7-is-pts">Bàn</th></tr></thead>
                                <tbody>
                                    <?php foreach ($ctx['scorers'] as $i => $p) : ?>
                                        <tr>
                                            <td class="m7-is-rank"><span class="m7-rank<?php echo $i < 3 ? ' m7-zone-z1' : ''; ?>"><?php echo $i + 1; ?></span></td>
                                            <td class="m7-is-team">
                                                <?php echo svst_logo(svst_img('players', $p['photo'] ?: $p['id']), $p['name'], 32, 'm7-logo-player'); ?>
                                                <span><b><?php echo esc_html($p['name']); ?></b><small><?php echo esc_html(trim($p['nationality'] . ($p['age'] ? ' · ' . (int) $p['age'] . ' tuổi' : ''), ' ·')); ?></small></span>
                                            </td>
                                            <td class="m7-hide-svst m7-is-club"><?php echo svst_logo(svst_img('teams', $p['team_logo'] ?: $p['team_id']), $p['team_name'], 18); ?> <?php echo esc_html($p['team_name']); ?></td>
                                            <td><?php echo (int) $p['apps']; ?></td>
                                            <td class="m7-hide-svst"><?php echo $num($p['mins']); ?></td>
                                            <td class="m7-hide-svst"><?php echo (int) $p['goals'] ? round((int) $p['mins'] / (int) $p['goals']) . "'" : '–'; ?></td>
                                            <td><?php echo (int) $p['assists']; ?></td>
                                            <td class="m7-is-pts"><b><?php echo (int) $p['goals']; ?></b></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                    <?php if ($ctx['assists']) : ?>
                        <section class="m7-card m7-panel">
                            <header class="m7-panel-head"><h2>Kiến tạo nhiều nhất<?php echo svst_tip('Tính trong nhóm cầu thủ ghi bàn hàng đầu của giải.'); ?></h2></header>
                            <ol class="m7-toplist m7-toplist-grid">
                                <?php foreach ($ctx['assists'] as $p) : ?>
                                    <li>
                                        <?php echo svst_logo(svst_img('players', $p['photo'] ?: $p['id']), $p['name'], 30, 'm7-logo-player'); ?>
                                        <span><b><?php echo esc_html($p['name']); ?></b><small><?php echo esc_html($p['team_name']); ?> · <?php echo (int) $p['goals']; ?> bàn</small></span>
                                        <em><?php echo (int) $p['assists']; ?></em>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </section>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($ctx['clubs']) : ?>
                <div data-panel="doi-bong" hidden>
                    <div class="m7-clubs">
                        <?php foreach ($ctx['clubs'] as $t) :
                            $v = $t['venue']; ?>
                            <article class="m7-card m7-club">
                                <div class="m7-club-venue">
                                    <?php if ($v && ($src = svst_img('venues', $v['image'] ?: $v['id']))) : ?>
                                        <img src="<?php echo esc_url($src); ?>" alt="<?php echo esc_attr($v['name']); ?>" width="480" height="270" loading="lazy" decoding="async" referrerpolicy="no-referrer" onerror="this.remove()">
                                    <?php endif; ?>
                                    <?php echo svst_logo(svst_img('teams', $t['logo'] ?: $t['id']), $t['name'], 56); ?>
                                </div>
                                <div class="m7-club-body">
                                    <div class="m7-club-name">
                                        <?php echo svst_logo(svst_img('teams', $t['logo'] ?: $t['id']), $t['name'], 40); ?>
                                        <span><b><?php echo esc_html($t['name']); ?></b><small><?php echo esc_html(trim($t['code'] . ($t['founded'] ? ' · Thành lập ' . $t['founded'] : ''), ' ·')); ?></small></span>
                                    </div>
                                    <?php if ($v) : ?>
                                        <ul class="m7-club-meta">
                                            <li><span>Sân</span><b><?php echo esc_html($v['name']); ?></b></li>
                                            <li><span>Thành phố</span><b><?php echo esc_html($v['city']); ?></b></li>
                                            <?php if ($v['capacity']) : ?><li><span>Sức chứa</span><b><?php echo $num($v['capacity']); ?></b></li><?php endif; ?>
                                            <?php if ($v['surface']) : ?><li><span>Mặt sân</span><b><?php echo esc_html($surface[$v['surface']] ?? $v['surface']); ?></b></li><?php endif; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php
get_footer();
}

function svst_view_standings_index(): void {

$ctx = svst_ctx();
$preview = $ctx['preview'];
$total = array_sum(array_map('count', $ctx['countries']));
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <?php svst_page_head('', "BXH mới nhất của $total giải đấu", [svst_section_label('standings') => '']); ?>
        <div class="m7-browse">
            <?php svst_part('browse-nav', ['featured' => $ctx['featured'], 'countries' => $ctx['countries'], 'base' => 'standings', 'current' => $preview ? (int) $preview['league']['id'] : 0]); ?>
            <div class="m7-browse-main">
                <?php if ($preview) :
                    $l = $preview['league'];
                    svst_part('league-head', [
                        'league' => $l,
                        'season' => $preview['season'],
                        'seasons' => [],
                        'meta' => trim(svst_country_name($l) . ' · Mùa ' . SVST_API::season((int) $l['id'], (int) $preview['season']), ' ·'),
                        'links' => ['Xem chi tiết' => svst_url_league($l, 'standings'), 'Lịch & kết quả' => isset(svst_league_catalog()[$l['id']]) ? svst_url_league($l) : ''],
                    ]); ?>
                    <section class="m7-card m7-panel">
                        <?php svst_part('standings-table', ['groups' => $preview['groups']]); ?>
                    </section>
                <?php else :
                    svst_empty('Chưa có dữ liệu bảng xếp hạng.', '🏆');
                endif; ?>
            </div>
        </div>
    </div>
</main>
<?php
get_footer();
}

function svst_view_standings(): void {

$ctx = svst_ctx();
$league = $ctx['league'];
$name = svst_league_name($league);
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <?php svst_page_head('', '', [svst_section_label('standings') => svst_url('standings'), $name => '']); ?>
        <div class="m7-browse">
            <?php svst_part('browse-nav', ['featured' => $ctx['featured'], 'countries' => $ctx['countries'], 'base' => 'standings', 'current' => (int) $league['id']]); ?>
            <div class="m7-browse-main">
                <?php svst_part('league-head', [
                    'league' => $league,
                    'season' => $ctx['season'],
                    'seasons' => $ctx['seasons'],
                    'base' => svst_url_league($league, 'standings'),
                    'meta' => trim(svst_country_name($league) . ' · Mùa ' . SVST_API::season((int) $league['id'], (int) $ctx['season']), ' ·'),
                    'links' => ['Lịch & kết quả' => isset(svst_league_catalog()[$league['id']]) ? svst_url_season(svst_url_league($league), $ctx['season'], (int) (svst_league_catalog()[$league['id']]['season'] ?? 0)) : ''],
                ]); ?>
                <section class="m7-card m7-panel">
                    <?php $ctx['groups'] ? svst_part('standings-table', ['groups' => $ctx['groups']]) : svst_empty('Chưa có bảng xếp hạng cho mùa này.', '🏆'); ?>
                </section>
            </div>
        </div>
    </div>
</main>
<?php
get_footer();
}

svst_view();
