<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
$league = $ctx['league'];
$season = $ctx['data'];
$year = (int) $ctx['year'];
$list = 'bdp_match_list';

$players = function (array $rows, string $sort = 'goals', int $limit = 0): string {
    if (!$rows) {
        return bdp_empty('Chưa có thống kê cầu thủ.');
    }
    usort($rows, fn ($a, $b) => match ($sort) {
        'assists' => array((int) $b['assists'], (int) $b['goals'], (int) $a['mins']) <=> array((int) $a['assists'], (int) $a['goals'], (int) $b['mins']),
        'ga' => array((int) $b['goals'] + (int) $b['assists'], (int) $b['goals']) <=> array((int) $a['goals'] + (int) $a['assists'], (int) $a['goals']),
        default => array((int) $b['goals'], (int) $b['assists'], (int) $a['mins']) <=> array((int) $a['goals'], (int) $a['assists'], (int) $b['mins']),
    });
    if ($sort === 'assists') {
        $rows = array_values(array_filter($rows, fn ($p) => (int) $p['assists'] > 0));
    }
    $rows = $limit ? array_slice($rows, 0, $limit) : $rows;
    if (!$rows) {
        return bdp_empty('Chưa có dữ liệu.');
    }
    $html = '<div class="bdp-ledger-holder"><table class="bdp-ledger"><thead><tr><th>#</th><th class="bdp-by-team">Cầu thủ</th>'
        . '<th>Trận</th><th class="bdp-by-wide">Phút</th><th>Bàn</th><th>KT</th><th class="bdp-by-wide">B+KT</th><th class="bdp-by-wide">Phút/bàn</th></tr></thead><tbody>';
    foreach ($rows as $i => $p) {
        $goals = (int) $p['goals'];
        $meta = array_filter(array(
            $p['nationality'] ? (string) $p['nationality'] : '',
            $p['age'] ? (int) $p['age'] . ' tuổi' : '',
        ));
        $html .= sprintf(
            '<tr><td><span class="bdp-rung">%d</span></td><td class="bdp-by-team">%s<span><b>%s</b><small>%s%s%s</small></span></td><td>%d</td><td class="bdp-by-wide">%s</td><td>%s</td><td>%s</td><td class="bdp-by-wide">%d</td><td class="bdp-by-wide">%s</td></tr>',
            $i + 1,
            bdp_img('players', $p['photo'] ?: $p['id'], 'Ảnh ' . $p['name'], 36),
            esc_html($p['name']),
            bdp_img('teams', $p['team_logo'] ?: $p['team_id'], 'Logo ' . $p['team_name'], 16),
            esc_html($p['team_name']),
            $meta ? ' · ' . esc_html(implode(' · ', $meta)) : '',
            (int) $p['apps'],
            number_format_i18n((int) $p['mins']),
            $sort === 'assists' ? $goals : '<b>' . $goals . '</b>',
            $sort === 'assists' ? '<b>' . (int) $p['assists'] . '</b>' : (int) $p['assists'],
            $goals + (int) $p['assists'],
            $goals ? (int) round((int) $p['mins'] / $goals) . '\'' : '–'
        );
    }
    return $html . '</tbody></table></div>';
};

$leaders = function (array $rows, string $key, string $unit): string {
    if (!$rows) {
        return bdp_empty('Chưa có dữ liệu.');
    }
    $html = '<ol class="bdp-scorers">';
    foreach ($rows as $r) {
        $html .= '<li>' . bdp_img('teams', $r['team']['logo'], 'Logo ' . $r['team']['name'], 20) . '<span>' . esc_html($r['team']['name']) . '<small>' . (int) $r['pl'] . ' trận</small></span><b>' . (int) $r[$key] . '<small> ' . esc_html($unit) . '</small></b></li>';
    }
    return $html . '</ol>';
};

get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_breadcrumbs(array(array('Giải đấu', bdp_url('leagues')), array($league['name']))); ?>
        <header class="bdp-front">
            <?php echo bdp_img('leagues', $league['logo'], 'Logo ' . $league['name'], 72, array('eager' => true)); ?>
            <div>
                <p class="bdp-front-uptitle"><?php echo $league['country'] === 'World' ? 'Quốc tế' : bdp_img('flags', $league['flag'], 'Cờ ' . $league['country_vi'], 18) . esc_html($league['country_vi']); ?></p>
                <h2><?php echo esc_html($league['name']); ?></h2>
                <?php if (!is_wp_error($season) && $season['start']) : ?>
                    <p><?php echo esc_html('Mùa ' . bdp_season_label($season) . ' · ' . date_i18n('d/m/Y', strtotime($season['start'])) . ' – ' . date_i18n('d/m/Y', strtotime($season['end']))); ?></p>
                <?php endif; ?>
            </div>
            <?php if (count($ctx['seasons']) > 1) : ?>
                <label class="bdp-term">
                    <span>Mùa giải</span>
                    <select id="bdp-league-season" name="mua" data-navigate aria-label="Chọn mùa giải">
                        <?php foreach ($ctx['seasons'] as $y => $caps) :
                            $label = BDP_API::season((int) $league['id'], (int) $y, (int) $league['season']);
                            $href = add_query_arg($y === $league['season'] ? array() : array('mua' => $y), bdp_league_url($league)); ?>
                            <option value="<?php echo esc_url($href); ?>"<?php selected(!is_wp_error($season) && $y === $season['season']); ?>><?php echo esc_html($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
        </header>
        <?php
        $ok = !is_wp_error($season);
        $done_any = $ok && (bool) array_filter($season['fixtures'], fn ($m) => bdp_state($m) === 'done');
        $has = array(
            '' => true,
            'lich-thi-dau' => $ok && (bool) array_filter($season['fixtures'], fn ($m) => in_array(bdp_state($m), array('ns', 'live', 'ht'), true)),
            'ket-qua' => $done_any,
            'bang-xep-hang' => $ok && (bool) $season['standings'],
            'thong-ke' => $done_any,
            'vua-pha-luoi' => $ok && (bool) $season['scorers'],
        );
        $panel = fn (string $slug) => $slug === '' ? 'tong-quan' : $slug;
        echo '<nav class="bdp-tabbox bdp-by-links" aria-label="Mục giải đấu" data-hash-tabs>';
        foreach (BDP_LEAGUE_TABS as $slug => $label) {
            echo $has[$slug]
                ? '<a href="#' . $panel($slug) . '"' . ($slug === '' ? ' aria-current="page"' : '') . '>' . esc_html($label) . '</a>'
                : '<span aria-disabled="true">' . esc_html($label) . '</span>';
        }
        echo '</nav>';
        ?>

        <?php if (is_wp_error($season)) : ?>
            <section class="bdp-compartment"><?php echo bdp_empty($season->get_error_message()); ?></section>
        <?php else :
            $fixtures = $season['fixtures'];
            $upcoming = array_values(array_filter($fixtures, fn ($m) => in_array(bdp_state($m), array('ns', 'live', 'ht'), true)));
            $finished = array_reverse(array_values(array_filter($fixtures, fn ($m) => bdp_state($m) === 'done')));
            $stats = bdp_season_stats($fixtures);
            $tiles = function (array $sum): string {
                $n = max(1, $sum['played']);
                $pct = fn (int $v) => (int) round($v * 100 / $n) . '%';
                $items = array(
                    array('Trận đã đá', $sum['played'] . '<small>/' . $sum['total'] . '</small>'),
                    array('Bàn thắng', number_format_i18n($sum['goals'])),
                    array('Bàn/trận', number_format($sum['goals'] / $n, 2, ',', '')),
                    array('Chủ nhà thắng', $pct($sum['home'])),
                    array('Hòa', $pct($sum['draw'])),
                    array('Đội khách thắng', $pct($sum['away'])),
                    array('Hai đội ghi bàn', $pct($sum['btts'])),
                    array('Trên 2,5 bàn', $pct($sum['over'])),
                );
                $html = '<ul class="bdp-tilebox">';
                foreach ($items as [$label, $value]) {
                    $html .= '<li><b>' . $value . '</b><span>' . esc_html($label) . '</span></li>';
                }
                return $html . '</ul>';
            };

            $open = fn (string $id) => '<div class="bdp-comppane" id="' . $id . '">';
            echo '<div class="bdp-cupsets">';

            echo $open('tong-quan');
            echo '<div class="bdp-pair">';
            echo bdp_card('Sắp diễn ra', $list(array_slice($upcoming, 0, 6), 'Chưa có lịch thi đấu mới.'), $has['lich-thi-dau'] ? '#lich-thi-dau' : '');
            echo bdp_card('Kết quả mới', $list(array_slice($finished, 0, 6), 'Chưa có kết quả.'), $has['ket-qua'] ? '#ket-qua' : '');
            echo '</div>';
            echo $stats['sum']['played'] ? bdp_card('Số liệu mùa giải', $tiles($stats['sum']), '#thong-ke', 'Thống kê chi tiết') : '';
            echo $season['standings'] ? bdp_card('Bảng xếp hạng', bdp_tables(array_slice($season['standings'], 0, 2), array('limit' => count($season['standings']) > 1 ? 4 : 8)), '#bang-xep-hang') : '';
            echo $season['scorers']
                ? '<div class="bdp-pair">' . bdp_card('Vua phá lưới', $players($season['scorers'], 'goals', 5) . bdp_scorers_note($season['scorers'], $season['standings']), '#vua-pha-luoi') . bdp_card('Kiến tạo', $players($season['scorers'], 'assists', 5), '#vua-pha-luoi') . '</div>'
                : '';
            echo '</div>';

            foreach (array('lich-thi-dau', 'ket-qua') as $kind) {
                echo $open($kind) . bdp_round_block($season, (int) $league['id'], $kind) . '</div>';
            }

            echo $open('bang-xep-hang');
            echo '<section class="bdp-compartment"><header class="bdp-compartment-topline"><h2>Bảng xếp hạng ' . esc_html($league['name']) . '</h2></header><div class="bdp-compartment-bulk">'
                . ($season['standings'] ? bdp_tables($season['standings']) : bdp_empty('Chưa có bảng xếp hạng.')) . '</div></section>';
            echo '</div>';

            echo $open('thong-ke');
            if ($stats['sum']['played']) {
                echo bdp_card('Tổng quan mùa giải', $tiles($stats['sum']));
                echo '<div class="bdp-pair">';
                foreach ($stats['leaders'] as [$title, $unit, $key, $rows]) {
                    echo bdp_card($title, $leaders($rows, $key, $unit));
                }
                echo '</div>';
                echo '<div class="bdp-pair">';
                echo bdp_card('Thắng đậm nhất', $list($stats['biggest'], 'Chưa có dữ liệu.'));
                echo bdp_card('Nhiều bàn thắng nhất', $list($stats['highest'], 'Chưa có dữ liệu.'));
                echo '</div>';
                $few = count($stats['home']) > 100 ? array('limit' => 50) : array();
                echo '<section class="bdp-compartment" data-tabs><header class="bdp-compartment-topline"><h2>Thành tích sân nhà / sân khách</h2></header>'
                    . '<div class="bdp-tabbox" role="tablist" aria-label="Sân"><button type="button" role="tab" id="bdp-tab-home" aria-controls="bdp-bxh-home" aria-selected="true">Sân nhà</button>'
                    . '<button type="button" role="tab" id="bdp-tab-away" aria-controls="bdp-bxh-away" aria-selected="false" tabindex="-1">Sân khách</button></div>'
                    . '<div class="bdp-compartment-bulk" role="tabpanel" id="bdp-bxh-home" aria-labelledby="bdp-tab-home">' . bdp_table($stats['home'], $few) . '</div>'
                    . '<div class="bdp-compartment-bulk" role="tabpanel" id="bdp-bxh-away" aria-labelledby="bdp-tab-away" hidden>' . bdp_table($stats['away'], $few) . '</div></section>';
            } else {
                echo bdp_card('Thống kê mùa giải', bdp_empty('Chưa có trận đấu nào kết thúc.'));
            }
            echo '</div>';

            echo $open('vua-pha-luoi');
            echo '<section class="bdp-compartment" data-tabs><header class="bdp-compartment-topline"><h2>Thống kê cầu thủ</h2></header>' . bdp_scorers_note($season['scorers'], $season['standings'])
                . '<div class="bdp-tabbox" role="tablist" aria-label="Xếp hạng cầu thủ">'
                . '<button type="button" role="tab" id="bdp-tab-goals" aria-controls="bdp-players-goals" aria-selected="true">Vua phá lưới</button>'
                . '<button type="button" role="tab" id="bdp-tab-assists" aria-controls="bdp-players-assists" aria-selected="false" tabindex="-1">Kiến tạo</button>'
                . '<button type="button" role="tab" id="bdp-tab-ga" aria-controls="bdp-players-ga" aria-selected="false" tabindex="-1">Bàn + kiến tạo</button></div>'
                . '<div class="bdp-compartment-bulk" role="tabpanel" id="bdp-players-goals" aria-labelledby="bdp-tab-goals">' . $players($season['scorers'], 'goals', 30) . '</div>'
                . '<div class="bdp-compartment-bulk" role="tabpanel" id="bdp-players-assists" aria-labelledby="bdp-tab-assists" hidden>' . $players($season['scorers'], 'assists', 30) . '</div>'
                . '<div class="bdp-compartment-bulk" role="tabpanel" id="bdp-players-ga" aria-labelledby="bdp-tab-ga" hidden>' . $players($season['scorers'], 'ga', 30) . '</div></section>';
            echo '</div>';

            echo '</div>';
        endif; ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
