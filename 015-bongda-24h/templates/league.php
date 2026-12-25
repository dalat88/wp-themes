<?php
defined('ABSPATH') || exit;
$ctx = bdhh_ctx();
$league = $ctx['league'];
$season = $ctx['data'];
$year = (int) $ctx['year'];
$list = 'bdhh_match_list';

$players = function (array $rows, string $sort = 'goals', int $limit = 0): string {
    if (!$rows) {
        return bdhh_empty('Chưa có thống kê cầu thủ.');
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
        return bdhh_empty('Chưa có dữ liệu.');
    }
    $html = '<div class="bdhh-tableau-shellbox"><table class="bdhh-tableau"><thead><tr><th>#</th><th class="bdhh-at-team">Cầu thủ</th>'
        . '<th>Trận</th><th class="bdhh-at-wide">Phút</th><th>Bàn</th><th>KT</th><th class="bdhh-at-wide">B+KT</th><th class="bdhh-at-wide">Phút/bàn</th></tr></thead><tbody>';
    foreach ($rows as $i => $p) {
        $goals = (int) $p['goals'];
        $meta = array_filter(array(
            $p['nationality'] ? (string) $p['nationality'] : '',
            $p['age'] ? (int) $p['age'] . ' tuổi' : '',
        ));
        $html .= sprintf(
            '<tr><td><span class="bdhh-rank">%d</span></td><td class="bdhh-at-team">%s<span><b>%s</b><small>%s%s%s</small></span></td><td>%d</td><td class="bdhh-at-wide">%s</td><td>%s</td><td>%s</td><td class="bdhh-at-wide">%d</td><td class="bdhh-at-wide">%s</td></tr>',
            $i + 1,
            bdhh_img('players', $p['photo'] ?: $p['id'], 'Ảnh ' . $p['name'], 36),
            esc_html($p['name']),
            bdhh_img('teams', $p['team_logo'] ?: $p['team_id'], 'Logo ' . $p['team_name'], 16),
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
        return bdhh_empty('Chưa có dữ liệu.');
    }
    $html = '<ol class="bdhh-frontrunners">';
    foreach ($rows as $r) {
        $html .= '<li>' . bdhh_img('teams', $r['team']['logo'], 'Logo ' . $r['team']['name'], 20) . '<span>' . esc_html($r['team']['name']) . '<small>' . (int) $r['pl'] . ' trận</small></span><b>' . (int) $r[$key] . '<small> ' . esc_html($unit) . '</small></b></li>';
    }
    return $html . '</ol>';
};

get_header();
?>
<div class="bdhh-shellbox bdhh-gridbox">
    <div class="bdhh-flow">
        <?php echo bdhh_breadcrumbs(array(array('Giải đấu', bdhh_url('leagues')), array($league['name']))); ?>
        <header class="bdhh-jacket">
            <?php echo bdhh_img('leagues', $league['logo'], 'Logo ' . $league['name'], 72, array('eager' => true)); ?>
            <div>
                <p class="bdhh-jacket-pretitle"><?php echo $league['country'] === 'World' ? 'Quốc tế' : bdhh_img('flags', $league['flag'], 'Cờ ' . $league['country_vi'], 18) . esc_html($league['country_vi']); ?></p>
                <h2><?php echo esc_html($league['name']); ?></h2>
                <?php if (!is_wp_error($season) && $season['start']) : ?>
                    <p><?php echo esc_html('Mùa ' . bdhh_season_label($season) . ' · ' . date_i18n('d/m/Y', strtotime($season['start'])) . ' – ' . date_i18n('d/m/Y', strtotime($season['end']))); ?></p>
                <?php endif; ?>
            </div>
            <?php if (count($ctx['seasons']) > 1) : ?>
                <label class="bdhh-yearset">
                    <span>Mùa giải</span>
                    <select id="bdhh-league-season" name="mua" data-navigate aria-label="Chọn mùa giải">
                        <?php foreach ($ctx['seasons'] as $y => $caps) :
                            $label = BDHH_API::season((int) $league['id'], (int) $y, (int) $league['season']);
                            $href = add_query_arg($y === $league['season'] ? array() : array('mua' => $y), bdhh_league_url($league)); ?>
                            <option value="<?php echo esc_url($href); ?>"<?php selected(!is_wp_error($season) && $y === $season['season']); ?>><?php echo esc_html($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
        </header>
        <?php
        $ok = !is_wp_error($season);
        $done_any = $ok && (bool) array_filter($season['fixtures'], fn ($m) => bdhh_state($m) === 'done');
        $has = array(
            '' => true,
            'lich-thi-dau' => $ok && (bool) array_filter($season['fixtures'], fn ($m) => in_array(bdhh_state($m), array('ns', 'live', 'ht'), true)),
            'ket-qua' => $done_any,
            'bang-xep-hang' => $ok && (bool) $season['standings'],
            'thong-ke' => $done_any,
            'vua-pha-luoi' => $ok && (bool) $season['scorers'],
        );
        $panel = fn (string $slug) => $slug === '' ? 'tong-quan' : $slug;
        echo '<nav class="bdhh-tablist bdhh-at-links" aria-label="Mục giải đấu" data-hash-tabs>';
        foreach (BDHH_LEAGUE_TABS as $slug => $label) {
            echo $has[$slug]
                ? '<a href="#' . $panel($slug) . '"' . ($slug === '' ? ' aria-current="page"' : '') . '>' . esc_html($label) . '</a>'
                : '<span aria-disabled="true">' . esc_html($label) . '</span>';
        }
        echo '</nav>';
        ?>

        <?php if (is_wp_error($season)) : ?>
            <section class="bdhh-block"><?php echo bdhh_empty($season->get_error_message()); ?></section>
        <?php else :
            $fixtures = $season['fixtures'];
            $upcoming = array_values(array_filter($fixtures, fn ($m) => in_array(bdhh_state($m), array('ns', 'live', 'ht'), true)));
            $finished = array_reverse(array_values(array_filter($fixtures, fn ($m) => bdhh_state($m) === 'done')));
            $stats = bdhh_season_stats($fixtures);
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
                $html = '<ul class="bdhh-tilebox">';
                foreach ($items as [$label, $value]) {
                    $html .= '<li><b>' . $value . '</b><span>' . esc_html($label) . '</span></li>';
                }
                return $html . '</ul>';
            };

            $open = fn (string $id) => '<div class="bdhh-cuppane" id="' . $id . '">';
            echo '<div class="bdhh-cuppanes">';

            echo $open('tong-quan');
            echo '<div class="bdhh-pair">';
            echo bdhh_card('Sắp diễn ra', $list(array_slice($upcoming, 0, 6), 'Chưa có lịch thi đấu mới.'), $has['lich-thi-dau'] ? '#lich-thi-dau' : '');
            echo bdhh_card('Kết quả mới', $list(array_slice($finished, 0, 6), 'Chưa có kết quả.'), $has['ket-qua'] ? '#ket-qua' : '');
            echo '</div>';
            echo $stats['sum']['played'] ? bdhh_card('Số liệu mùa giải', $tiles($stats['sum']), '#thong-ke', 'Thống kê chi tiết') : '';
            echo $season['standings'] ? bdhh_card('Bảng xếp hạng', bdhh_tables(array_slice($season['standings'], 0, 2), array('limit' => count($season['standings']) > 1 ? 4 : 8)), '#bang-xep-hang') : '';
            echo $season['scorers']
                ? '<div class="bdhh-pair">' . bdhh_card('Vua phá lưới', $players($season['scorers'], 'goals', 5) . bdhh_scorers_note($season['scorers'], $season['standings']), '#vua-pha-luoi') . bdhh_card('Kiến tạo', $players($season['scorers'], 'assists', 5), '#vua-pha-luoi') . '</div>'
                : '';
            echo '</div>';

            foreach (array('lich-thi-dau', 'ket-qua') as $kind) {
                echo $open($kind) . bdhh_round_block($season, (int) $league['id'], $kind) . '</div>';
            }

            echo $open('bang-xep-hang');
            echo '<section class="bdhh-block"><header class="bdhh-block-upperbar"><h2>Bảng xếp hạng ' . esc_html($league['name']) . '</h2></header><div class="bdhh-block-inner">'
                . ($season['standings'] ? bdhh_tables($season['standings']) : bdhh_empty('Chưa có bảng xếp hạng.')) . '</div></section>';
            echo '</div>';

            echo $open('thong-ke');
            if ($stats['sum']['played']) {
                echo bdhh_card('Tổng quan mùa giải', $tiles($stats['sum']));
                echo '<div class="bdhh-pair">';
                foreach ($stats['leaders'] as [$title, $unit, $key, $rows]) {
                    echo bdhh_card($title, $leaders($rows, $key, $unit));
                }
                echo '</div>';
                echo '<div class="bdhh-pair">';
                echo bdhh_card('Thắng đậm nhất', $list($stats['biggest'], 'Chưa có dữ liệu.'));
                echo bdhh_card('Nhiều bàn thắng nhất', $list($stats['highest'], 'Chưa có dữ liệu.'));
                echo '</div>';
                $few = count($stats['home']) > 100 ? array('limit' => 50) : array();
                echo '<section class="bdhh-block" data-tabs><header class="bdhh-block-upperbar"><h2>Thành tích sân nhà / sân khách</h2></header>'
                    . '<div class="bdhh-tablist" role="tablist" aria-label="Sân"><button type="button" role="tab" id="bdhh-tab-home" aria-controls="bdhh-bxh-home" aria-selected="true">Sân nhà</button>'
                    . '<button type="button" role="tab" id="bdhh-tab-away" aria-controls="bdhh-bxh-away" aria-selected="false" tabindex="-1">Sân khách</button></div>'
                    . '<div class="bdhh-block-inner" role="tabpanel" id="bdhh-bxh-home" aria-labelledby="bdhh-tab-home">' . bdhh_table($stats['home'], $few) . '</div>'
                    . '<div class="bdhh-block-inner" role="tabpanel" id="bdhh-bxh-away" aria-labelledby="bdhh-tab-away" hidden>' . bdhh_table($stats['away'], $few) . '</div></section>';
            } else {
                echo bdhh_card('Thống kê mùa giải', bdhh_empty('Chưa có trận đấu nào kết thúc.'));
            }
            echo '</div>';

            echo $open('vua-pha-luoi');
            echo '<section class="bdhh-block" data-tabs><header class="bdhh-block-upperbar"><h2>Thống kê cầu thủ</h2></header>' . bdhh_scorers_note($season['scorers'], $season['standings'])
                . '<div class="bdhh-tablist" role="tablist" aria-label="Xếp hạng cầu thủ">'
                . '<button type="button" role="tab" id="bdhh-tab-goals" aria-controls="bdhh-players-goals" aria-selected="true">Vua phá lưới</button>'
                . '<button type="button" role="tab" id="bdhh-tab-assists" aria-controls="bdhh-players-assists" aria-selected="false" tabindex="-1">Kiến tạo</button>'
                . '<button type="button" role="tab" id="bdhh-tab-ga" aria-controls="bdhh-players-ga" aria-selected="false" tabindex="-1">Bàn + kiến tạo</button></div>'
                . '<div class="bdhh-block-inner" role="tabpanel" id="bdhh-players-goals" aria-labelledby="bdhh-tab-goals">' . $players($season['scorers'], 'goals', 30) . '</div>'
                . '<div class="bdhh-block-inner" role="tabpanel" id="bdhh-players-assists" aria-labelledby="bdhh-tab-assists" hidden>' . $players($season['scorers'], 'assists', 30) . '</div>'
                . '<div class="bdhh-block-inner" role="tabpanel" id="bdhh-players-ga" aria-labelledby="bdhh-tab-ga" hidden>' . $players($season['scorers'], 'ga', 30) . '</div></section>';
            echo '</div>';

            echo '</div>';
        endif; ?>
    </div>
    <aside class="bdhh-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
