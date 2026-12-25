<?php
defined('ABSPATH') || exit;
$ctx = knc_ctx();
$league = $ctx['league'];
$season = $ctx['data'];
$year = (int) $ctx['year'];
$list = 'knc_match_list';

$players = function (array $rows, string $sort = 'goals', int $limit = 0): string {
    if (!$rows) {
        return knc_empty('Chưa có thống kê cầu thủ.');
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
        return knc_empty('Chưa có dữ liệu.');
    }
    $html = '<div class="knc-sheet-shellbox"><table class="knc-sheet"><thead><tr><th>#</th><th class="knc-may-team">Cầu thủ</th>'
        . '<th>Trận</th><th class="knc-may-wide">Phút</th><th>Bàn</th><th>KT</th><th class="knc-may-wide">B+KT</th><th class="knc-may-wide">Phút/bàn</th></tr></thead><tbody>';
    foreach ($rows as $i => $p) {
        $goals = (int) $p['goals'];
        $meta = array_filter(array(
            $p['nationality'] ? (string) $p['nationality'] : '',
            $p['age'] ? (int) $p['age'] . ' tuổi' : '',
        ));
        $html .= sprintf(
            '<tr><td><span class="knc-spotnum">%d</span></td><td class="knc-may-team">%s<span><b>%s</b><small>%s%s%s</small></span></td><td>%d</td><td class="knc-may-wide">%s</td><td>%s</td><td>%s</td><td class="knc-may-wide">%d</td><td class="knc-may-wide">%s</td></tr>',
            $i + 1,
            knc_img('players', $p['photo'] ?: $p['id'], 'Ảnh ' . $p['name'], 36),
            esc_html($p['name']),
            knc_img('teams', $p['team_logo'] ?: $p['team_id'], 'Logo ' . $p['team_name'], 16),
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
        return knc_empty('Chưa có dữ liệu.');
    }
    $html = '<ol class="knc-leaders">';
    foreach ($rows as $r) {
        $html .= '<li>' . knc_img('teams', $r['team']['logo'], 'Logo ' . $r['team']['name'], 20) . '<span>' . esc_html($r['team']['name']) . '<small>' . (int) $r['pl'] . ' trận</small></span><b>' . (int) $r[$key] . '<small> ' . esc_html($unit) . '</small></b></li>';
    }
    return $html . '</ol>';
};

get_header();
?>
<div class="knc-shellbox knc-mesh">
    <div class="knc-flow">
        <?php echo knc_breadcrumbs(array(array('Giải đấu', knc_url('leagues')), array($league['name']))); ?>
        <header class="knc-front">
            <?php echo knc_img('leagues', $league['logo'], 'Logo ' . $league['name'], 72, array('eager' => true)); ?>
            <div>
                <p class="knc-front-uptitle"><?php echo $league['country'] === 'World' ? 'Quốc tế' : knc_img('flags', $league['flag'], 'Cờ ' . $league['country_vi'], 18) . esc_html($league['country_vi']); ?></p>
                <h2><?php echo esc_html($league['name']); ?></h2>
                <?php if (!is_wp_error($season) && $season['start']) : ?>
                    <p><?php echo esc_html('Mùa ' . knc_season_label($season) . ' · ' . date_i18n('d/m/Y', strtotime($season['start'])) . ' – ' . date_i18n('d/m/Y', strtotime($season['end']))); ?></p>
                <?php endif; ?>
            </div>
            <?php if (count($ctx['seasons']) > 1) : ?>
                <label class="knc-seasonbox">
                    <span>Mùa giải</span>
                    <select id="knc-league-season" name="mua" data-navigate aria-label="Chọn mùa giải">
                        <?php foreach ($ctx['seasons'] as $y => $caps) :
                            $label = KNC_API::season((int) $league['id'], (int) $y, (int) $league['season']);
                            $href = add_query_arg($y === $league['season'] ? array() : array('mua' => $y), knc_league_url($league)); ?>
                            <option value="<?php echo esc_url($href); ?>"<?php selected(!is_wp_error($season) && $y === $season['season']); ?>><?php echo esc_html($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
        </header>
        <?php
        $ok = !is_wp_error($season);
        $done_any = $ok && (bool) array_filter($season['fixtures'], fn ($m) => knc_state($m) === 'done');
        $has = array(
            '' => true,
            'lich-thi-dau' => $ok && (bool) array_filter($season['fixtures'], fn ($m) => in_array(knc_state($m), array('ns', 'live', 'ht'), true)),
            'ket-qua' => $done_any,
            'bang-xep-hang' => $ok && (bool) $season['standings'],
            'thong-ke' => $done_any,
            'vua-pha-luoi' => $ok && (bool) $season['scorers'],
        );
        $panel = fn (string $slug) => $slug === '' ? 'tong-quan' : $slug;
        echo '<nav class="knc-tabkit knc-may-links" aria-label="Mục giải đấu" data-hash-tabs>';
        foreach (KNC_LEAGUE_TABS as $slug => $label) {
            echo $has[$slug]
                ? '<a href="#' . $panel($slug) . '"' . ($slug === '' ? ' aria-current="page"' : '') . '>' . esc_html($label) . '</a>'
                : '<span aria-disabled="true">' . esc_html($label) . '</span>';
        }
        echo '</nav>';
        ?>

        <?php if (is_wp_error($season)) : ?>
            <section class="knc-compartment"><?php echo knc_empty($season->get_error_message()); ?></section>
        <?php else :
            $fixtures = $season['fixtures'];
            $upcoming = array_values(array_filter($fixtures, fn ($m) => in_array(knc_state($m), array('ns', 'live', 'ht'), true)));
            $finished = array_reverse(array_values(array_filter($fixtures, fn ($m) => knc_state($m) === 'done')));
            $stats = knc_season_stats($fixtures);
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
                $html = '<ul class="knc-tilebox">';
                foreach ($items as [$label, $value]) {
                    $html .= '<li><b>' . $value . '</b><span>' . esc_html($label) . '</span></li>';
                }
                return $html . '</ul>';
            };

            $open = fn (string $id) => '<div class="knc-cupset" id="' . $id . '">';
            echo '<div class="knc-cuppanes">';

            echo $open('tong-quan');
            echo '<div class="knc-twin">';
            echo knc_card('Sắp diễn ra', $list(array_slice($upcoming, 0, 6), 'Chưa có lịch thi đấu mới.'), $has['lich-thi-dau'] ? '#lich-thi-dau' : '');
            echo knc_card('Kết quả mới', $list(array_slice($finished, 0, 6), 'Chưa có kết quả.'), $has['ket-qua'] ? '#ket-qua' : '');
            echo '</div>';
            echo $stats['sum']['played'] ? knc_card('Số liệu mùa giải', $tiles($stats['sum']), '#thong-ke', 'Thống kê chi tiết') : '';
            echo $season['standings'] ? knc_card('Bảng xếp hạng', knc_tables(array_slice($season['standings'], 0, 2), array('limit' => count($season['standings']) > 1 ? 4 : 8)), '#bang-xep-hang') : '';
            echo $season['scorers']
                ? '<div class="knc-twin">' . knc_card('Vua phá lưới', $players($season['scorers'], 'goals', 5) . knc_scorers_note($season['scorers'], $season['standings']), '#vua-pha-luoi') . knc_card('Kiến tạo', $players($season['scorers'], 'assists', 5), '#vua-pha-luoi') . '</div>'
                : '';
            echo '</div>';

            foreach (array('lich-thi-dau', 'ket-qua') as $kind) {
                echo $open($kind) . knc_round_block($season, (int) $league['id'], $kind) . '</div>';
            }

            echo $open('bang-xep-hang');
            echo '<section class="knc-compartment"><header class="knc-compartment-crown"><h2>Bảng xếp hạng ' . esc_html($league['name']) . '</h2></header><div class="knc-compartment-content">'
                . ($season['standings'] ? knc_tables($season['standings']) : knc_empty('Chưa có bảng xếp hạng.')) . '</div></section>';
            echo '</div>';

            echo $open('thong-ke');
            if ($stats['sum']['played']) {
                echo knc_card('Tổng quan mùa giải', $tiles($stats['sum']));
                echo '<div class="knc-twin">';
                foreach ($stats['leaders'] as [$title, $unit, $key, $rows]) {
                    echo knc_card($title, $leaders($rows, $key, $unit));
                }
                echo '</div>';
                echo '<div class="knc-twin">';
                echo knc_card('Thắng đậm nhất', $list($stats['biggest'], 'Chưa có dữ liệu.'));
                echo knc_card('Nhiều bàn thắng nhất', $list($stats['highest'], 'Chưa có dữ liệu.'));
                echo '</div>';
                $few = count($stats['home']) > 100 ? array('limit' => 50) : array();
                echo '<section class="knc-compartment" data-tabs><header class="knc-compartment-crown"><h2>Thành tích sân nhà / sân khách</h2></header>'
                    . '<div class="knc-tabkit" role="tablist" aria-label="Sân"><button type="button" role="tab" id="knc-tab-home" aria-controls="knc-bxh-home" aria-selected="true">Sân nhà</button>'
                    . '<button type="button" role="tab" id="knc-tab-away" aria-controls="knc-bxh-away" aria-selected="false" tabindex="-1">Sân khách</button></div>'
                    . '<div class="knc-compartment-content" role="tabpanel" id="knc-bxh-home" aria-labelledby="knc-tab-home">' . knc_table($stats['home'], $few) . '</div>'
                    . '<div class="knc-compartment-content" role="tabpanel" id="knc-bxh-away" aria-labelledby="knc-tab-away" hidden>' . knc_table($stats['away'], $few) . '</div></section>';
            } else {
                echo knc_card('Thống kê mùa giải', knc_empty('Chưa có trận đấu nào kết thúc.'));
            }
            echo '</div>';

            echo $open('vua-pha-luoi');
            echo '<section class="knc-compartment" data-tabs><header class="knc-compartment-crown"><h2>Thống kê cầu thủ</h2></header>' . knc_scorers_note($season['scorers'], $season['standings'])
                . '<div class="knc-tabkit" role="tablist" aria-label="Xếp hạng cầu thủ">'
                . '<button type="button" role="tab" id="knc-tab-goals" aria-controls="knc-players-goals" aria-selected="true">Vua phá lưới</button>'
                . '<button type="button" role="tab" id="knc-tab-assists" aria-controls="knc-players-assists" aria-selected="false" tabindex="-1">Kiến tạo</button>'
                . '<button type="button" role="tab" id="knc-tab-ga" aria-controls="knc-players-ga" aria-selected="false" tabindex="-1">Bàn + kiến tạo</button></div>'
                . '<div class="knc-compartment-content" role="tabpanel" id="knc-players-goals" aria-labelledby="knc-tab-goals">' . $players($season['scorers'], 'goals', 30) . '</div>'
                . '<div class="knc-compartment-content" role="tabpanel" id="knc-players-assists" aria-labelledby="knc-tab-assists" hidden>' . $players($season['scorers'], 'assists', 30) . '</div>'
                . '<div class="knc-compartment-content" role="tabpanel" id="knc-players-ga" aria-labelledby="knc-tab-ga" hidden>' . $players($season['scorers'], 'ga', 30) . '</div></section>';
            echo '</div>';

            echo '</div>';
        endif; ?>
    </div>
    <aside class="knc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
