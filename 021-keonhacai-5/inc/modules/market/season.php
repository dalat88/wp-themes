<?php
defined('ABSPATH') || exit;

const KNA_MK_SEASON_LEAGUES = array(39, 140, 135, 78, 61, 2, 340, 3, 88, 94, 40, 203, 144);

function kna_mk_season(): array
{
    $saved = (array) get_option('kna_mk_season', array());
    if (!empty($saved['rows'])) {
        if ($saved['at'] < time() - HOUR_IN_SECONDS && !wp_next_scheduled('kna_mk_season_run')) {
            wp_schedule_single_event(time(), 'kna_mk_season_run');
        }
        return $saved['rows'];
    }
    return kna_mk_season_run();
}

function kna_mk_season_run(): array
{
    $catalog = kna_catalog();
    $ids = array_values(array_filter(KNA_MK_SEASON_LEAGUES, fn ($id) => isset($catalog[$id])));
    KNA_API::prefetch(array_map(fn ($id) => "leagues/$id/" . $catalog[$id]['season'] . '.json', $ids));
    $rows = array();
    foreach ($ids as $id) {
        $s = kna_season($id);
        if (is_wp_error($s)) {
            continue;
        }
        $stats = kna_season_stats($s['fixtures']);
        $rows[$id] = array(
            'league' => array_intersect_key($s['league'], array_flip(array('id', 'name', 'short', 'name_en', 'logo', 'country', 'country_vi'))),
            'season' => kna_season_label($s),
            'scorers' => array_map(fn ($p) => array_intersect_key($p, array_flip(array('id', 'name', 'photo', 'team_id', 'team_name', 'team_logo', 'apps', 'mins', 'goals', 'assists'))), array_slice($s['scorers'], 0, 20)),
            'sum' => $stats['sum'],
            'attack' => array_slice($stats['leaders']['attack'][3], 0, 3),
        );
        unset($s, $stats);
    }
    if ($rows) {
        update_option('kna_mk_season', array('at' => time(), 'rows' => $rows), false);
    }
    return $rows;
}

add_action('kna_mk_season_run', 'kna_mk_season_run');
add_action('kna_mk_lines_run', 'kna_mk_season', 20);
add_action('after_switch_theme', function () {
    add_action('shutdown', 'kna_mk_season', PHP_INT_MAX - 1);
});
add_action('switch_theme', function () {
    delete_option('kna_mk_season');
    delete_option('kna_mk_lines');
});

function kna_mk_top_scorers(int $limit): array
{
    $rows = array();
    foreach (kna_mk_season() as $s) {
        foreach ($s['scorers'] as $p) {
            $rows[] = $p + array('league' => $s['league']);
        }
    }
    usort($rows, fn ($a, $b) => array((int) $b['goals'], (int) $b['assists'], (int) $a['mins']) <=> array((int) $a['goals'], (int) $a['assists'], (int) $b['mins']));
    return array_slice($rows, 0, $limit);
}
