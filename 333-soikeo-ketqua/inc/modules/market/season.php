<?php
defined('ABSPATH') || exit;

const SKKQ_MK_SEASON_LEAGUES = array(39, 140, 135, 78, 61, 2, 340, 3, 88, 94, 40, 203, 144);

function skkq_mk_season(): array
{
    $saved = (array) get_option('skkq_mk_season', array());
    if (!empty($saved['rows'])) {
        if ($saved['at'] < time() - HOUR_IN_SECONDS && !wp_next_scheduled('skkq_mk_season_run')) {
            wp_schedule_single_event(time(), 'skkq_mk_season_run');
        }
        return $saved['rows'];
    }
    return skkq_mk_season_run();
}

function skkq_mk_season_run(): array
{
    $catalog = skkq_catalog();
    $ids = array_values(array_filter(SKKQ_MK_SEASON_LEAGUES, fn ($id) => isset($catalog[$id])));
    SKKQ_API::prefetch(array_map(fn ($id) => "leagues/$id/" . $catalog[$id]['season'] . '.json', $ids));
    $rows = array();
    foreach ($ids as $id) {
        $s = skkq_season($id);
        if (is_wp_error($s)) {
            continue;
        }
        $stats = skkq_season_stats($s['fixtures']);
        $rows[$id] = array(
            'league' => array_intersect_key($s['league'], array_flip(array('id', 'name', 'short', 'name_en', 'logo', 'country', 'country_vi'))),
            'season' => skkq_season_label($s),
            'scorers' => array_map(fn ($p) => array_intersect_key($p, array_flip(array('id', 'name', 'photo', 'team_id', 'team_name', 'team_logo', 'apps', 'mins', 'goals', 'assists'))), array_slice($s['scorers'], 0, 20)),
            'sum' => $stats['sum'],
            'attack' => array_slice($stats['leaders']['attack'][3], 0, 3),
        );
        unset($s, $stats);
    }
    if ($rows) {
        update_option('skkq_mk_season', array('at' => time(), 'rows' => $rows), false);
    }
    return $rows;
}

add_action('skkq_mk_season_run', 'skkq_mk_season_run');
add_action('skkq_mk_lines_run', 'skkq_mk_season', 20);
add_action('after_switch_theme', function () {
    add_action('shutdown', 'skkq_mk_season', PHP_INT_MAX - 1);
});
add_action('switch_theme', function () {
    delete_option('skkq_mk_season');
    delete_option('skkq_mk_lines');
});

function skkq_mk_top_scorers(int $limit): array
{
    $rows = array();
    foreach (skkq_mk_season() as $s) {
        foreach ($s['scorers'] as $p) {
            $rows[] = $p + array('league' => $s['league']);
        }
    }
    usort($rows, fn ($a, $b) => array((int) $b['goals'], (int) $b['assists'], (int) $a['mins']) <=> array((int) $a['goals'], (int) $a['assists'], (int) $b['mins']));
    return array_slice($rows, 0, $limit);
}
