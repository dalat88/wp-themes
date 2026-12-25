<?php
defined('ABSPATH') || exit;
$ctx = nch_ctx();
$league = $ctx['league'];
$season = $ctx['data'];
$year = (int) $ctx['year'];
$list = 'nch_match_list';

$players = function (array $rows, string $sort = 'goals', int $limit = 0): string {
    if (!$rows) {
        return nch_empty('Chưa có thống kê cầu thủ.');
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
        return nch_empty('Chưa có dữ liệu.');
    }
    $html = '<div class="nch-datagrid-container"><table class="nch-datagrid"><thead><tr><th>#</th><th class="nch-be-team">Cầu thủ</th>'
        . '<th>Trận</th><th class="nch-be-wide">Phút</th><th>Bàn</th><th>KT</th><th class="nch-be-wide">B+KT</th><th class="nch-be-wide">Phút/bàn</th></tr></thead><tbody>';
    foreach ($rows as $i => $p) {
        $goals = (int) $p['goals'];
        $meta = array_filter(array(
            $p['nationality'] ? (string) $p['nationality'] : '',
            $p['age'] ? (int) $p['age'] . ' tuổi' : '',
        ));
        $html .= sprintf(
            '<tr><td><span class="nch-ordinal">%d</span></td><td class="nch-be-team">%s<span><b>%s</b><small>%s%s%s</small></span></td><td>%d</td><td class="nch-be-wide">%s</td><td>%s</td><td>%s</td><td class="nch-be-wide">%d</td><td class="nch-be-wide">%s</td></tr>',
            $i + 1,
            nch_img('players', $p['photo'] ?: $p['id'], 'Ảnh ' . $p['name'], 36),
            esc_html($p['name']),
            nch_img('teams', $p['team_logo'] ?: $p['team_id'], 'Logo ' . $p['team_name'], 16),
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
        return nch_empty('Chưa có dữ liệu.');
    }
    $html = '<ol class="nch-scorers">';
    foreach ($rows as $r) {
        $html .= '<li>' . nch_img('teams', $r['team']['logo'], 'Logo ' . $r['team']['name'], 20) . '<span>' . esc_html($r['team']['name']) . '<small>' . (int) $r['pl'] . ' trận</small></span><b>' . (int) $r[$key] . '<small> ' . esc_html($unit) . '</small></b></li>';
    }
    return $html . '</ol>';
};

get_header();
?>
<div class="nch-container nch-layout">
    <div class="nch-flow">
        <?php echo nch_breadcrumbs(array(array('Giải đấu', nch_url('leagues')), array($league['name']))); ?>
        <header class="nch-coverart">
            <?php echo nch_img('leagues', $league['logo'], 'Logo ' . $league['name'], 72, array('eager' => true)); ?>
            <div>
                <p class="nch-coverart-pretitle"><?php echo $league['country'] === 'World' ? 'Quốc tế' : nch_img('flags', $league['flag'], 'Cờ ' . $league['country_vi'], 18) . esc_html($league['country_vi']); ?></p>
                <h2><?php echo esc_html($league['name']); ?></h2>
                <?php if (!is_wp_error($season) && $season['start']) : ?>
                    <p><?php echo esc_html('Mùa ' . nch_season_label($season) . ' · ' . date_i18n('d/m/Y', strtotime($season['start'])) . ' – ' . date_i18n('d/m/Y', strtotime($season['end']))); ?></p>
                <?php endif; ?>
            </div>
            <?php if (count($ctx['seasons']) > 1) : ?>
                <label class="nch-campaign">
                    <span>Mùa giải</span>
                    <select id="nch-league-season" name="mua" data-navigate aria-label="Chọn mùa giải">
                        <?php foreach ($ctx['seasons'] as $y => $caps) :
                            $label = NCH_API::season((int) $league['id'], (int) $y, (int) $league['season']);
                            $href = add_query_arg($y === $league['season'] ? array() : array('mua' => $y), nch_league_url($league)); ?>
                            <option value="<?php echo esc_url($href); ?>"<?php selected(!is_wp_error($season) && $y === $season['season']); ?>><?php echo esc_html($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
        </header>
        <?php
        $ok = !is_wp_error($season);
        $done_any = $ok && (bool) array_filter($season['fixtures'], fn ($m) => nch_state($m) === 'done');
        $has = array(
            '' => true,
            'lich-thi-dau' => $ok && (bool) array_filter($season['fixtures'], fn ($m) => in_array(nch_state($m), array('ns', 'live', 'ht'), true)),
            'ket-qua' => $done_any,
            'bang-xep-hang' => $ok && (bool) $season['standings'],
            'thong-ke' => $done_any,
            'vua-pha-luoi' => $ok && (bool) $season['scorers'],
        );
        $panel = fn (string $slug) => $slug === '' ? 'tong-quan' : $slug;
        echo '<nav class="nch-tabkit nch-be-links" aria-label="Mục giải đấu" data-hash-tabs>';
        foreach (NCH_LEAGUE_TABS as $slug => $label) {
            echo $has[$slug]
                ? '<a href="#' . $panel($slug) . '"' . ($slug === '' ? ' aria-current="page"' : '') . '>' . esc_html($label) . '</a>'
                : '<span aria-disabled="true">' . esc_html($label) . '</span>';
        }
        echo '</nav>';
        ?>

        <?php if (is_wp_error($season)) : ?>
            <section class="nch-sheet"><?php echo nch_empty($season->get_error_message()); ?></section>
        <?php else :
            $fixtures = $season['fixtures'];
            $upcoming = array_values(array_filter($fixtures, fn ($m) => in_array(nch_state($m), array('ns', 'live', 'ht'), true)));
            $finished = array_reverse(array_values(array_filter($fixtures, fn ($m) => nch_state($m) === 'done')));
            $stats = nch_season_stats($fixtures);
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
                $html = '<ul class="nch-slabs">';
                foreach ($items as [$label, $value]) {
                    $html .= '<li><b>' . $value . '</b><span>' . esc_html($label) . '</span></li>';
                }
                return $html . '</ul>';
            };

            $open = fn (string $id) => '<div class="nch-leaguepane" id="' . $id . '">';
            echo '<div class="nch-cuppanes">';

            echo $open('tong-quan');
            echo '<div class="nch-couple">';
            echo nch_card('Sắp diễn ra', $list(array_slice($upcoming, 0, 6), 'Chưa có lịch thi đấu mới.'), $has['lich-thi-dau'] ? '#lich-thi-dau' : '');
            echo nch_card('Kết quả mới', $list(array_slice($finished, 0, 6), 'Chưa có kết quả.'), $has['ket-qua'] ? '#ket-qua' : '');
            echo '</div>';
            echo $stats['sum']['played'] ? nch_card('Số liệu mùa giải', $tiles($stats['sum']), '#thong-ke', 'Thống kê chi tiết') : '';
            echo $season['standings'] ? nch_card('Bảng xếp hạng', nch_tables(array_slice($season['standings'], 0, 2), array('limit' => count($season['standings']) > 1 ? 4 : 8)), '#bang-xep-hang') : '';
            echo $season['scorers']
                ? '<div class="nch-couple">' . nch_card('Vua phá lưới', $players($season['scorers'], 'goals', 5) . nch_scorers_note($season['scorers'], $season['standings']), '#vua-pha-luoi') . nch_card('Kiến tạo', $players($season['scorers'], 'assists', 5), '#vua-pha-luoi') . '</div>'
                : '';
            echo '</div>';

            foreach (array('lich-thi-dau', 'ket-qua') as $kind) {
                echo $open($kind) . nch_round_block($season, (int) $league['id'], $kind) . '</div>';
            }

            echo $open('bang-xep-hang');
            echo '<section class="nch-sheet"><header class="nch-sheet-lintel"><h2>Bảng xếp hạng ' . esc_html($league['name']) . '</h2></header><div class="nch-sheet-core">'
                . ($season['standings'] ? nch_tables($season['standings']) : nch_empty('Chưa có bảng xếp hạng.')) . '</div></section>';
            echo '</div>';

            echo $open('thong-ke');
            if ($stats['sum']['played']) {
                echo nch_card('Tổng quan mùa giải', $tiles($stats['sum']));
                echo '<div class="nch-couple">';
                foreach ($stats['leaders'] as [$title, $unit, $key, $rows]) {
                    echo nch_card($title, $leaders($rows, $key, $unit));
                }
                echo '</div>';
                echo '<div class="nch-couple">';
                echo nch_card('Thắng đậm nhất', $list($stats['biggest'], 'Chưa có dữ liệu.'));
                echo nch_card('Nhiều bàn thắng nhất', $list($stats['highest'], 'Chưa có dữ liệu.'));
                echo '</div>';
                $few = count($stats['home']) > 100 ? array('limit' => 50) : array();
                echo '<section class="nch-sheet" data-tabs><header class="nch-sheet-lintel"><h2>Thành tích sân nhà / sân khách</h2></header>'
                    . '<div class="nch-tabkit" role="tablist" aria-label="Sân"><button type="button" role="tab" id="nch-tab-home" aria-controls="nch-bxh-home" aria-selected="true">Sân nhà</button>'
                    . '<button type="button" role="tab" id="nch-tab-away" aria-controls="nch-bxh-away" aria-selected="false" tabindex="-1">Sân khách</button></div>'
                    . '<div class="nch-sheet-core" role="tabpanel" id="nch-bxh-home" aria-labelledby="nch-tab-home">' . nch_table($stats['home'], $few) . '</div>'
                    . '<div class="nch-sheet-core" role="tabpanel" id="nch-bxh-away" aria-labelledby="nch-tab-away" hidden>' . nch_table($stats['away'], $few) . '</div></section>';
            } else {
                echo nch_card('Thống kê mùa giải', nch_empty('Chưa có trận đấu nào kết thúc.'));
            }
            echo '</div>';

            echo $open('vua-pha-luoi');
            echo '<section class="nch-sheet" data-tabs><header class="nch-sheet-lintel"><h2>Thống kê cầu thủ</h2></header>' . nch_scorers_note($season['scorers'], $season['standings'])
                . '<div class="nch-tabkit" role="tablist" aria-label="Xếp hạng cầu thủ">'
                . '<button type="button" role="tab" id="nch-tab-goals" aria-controls="nch-players-goals" aria-selected="true">Vua phá lưới</button>'
                . '<button type="button" role="tab" id="nch-tab-assists" aria-controls="nch-players-assists" aria-selected="false" tabindex="-1">Kiến tạo</button>'
                . '<button type="button" role="tab" id="nch-tab-ga" aria-controls="nch-players-ga" aria-selected="false" tabindex="-1">Bàn + kiến tạo</button></div>'
                . '<div class="nch-sheet-core" role="tabpanel" id="nch-players-goals" aria-labelledby="nch-tab-goals">' . $players($season['scorers'], 'goals', 30) . '</div>'
                . '<div class="nch-sheet-core" role="tabpanel" id="nch-players-assists" aria-labelledby="nch-tab-assists" hidden>' . $players($season['scorers'], 'assists', 30) . '</div>'
                . '<div class="nch-sheet-core" role="tabpanel" id="nch-players-ga" aria-labelledby="nch-tab-ga" hidden>' . $players($season['scorers'], 'ga', 30) . '</div></section>';
            echo '</div>';

            echo '</div>';
        endif; ?>
    </div>
    <aside class="nch-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
