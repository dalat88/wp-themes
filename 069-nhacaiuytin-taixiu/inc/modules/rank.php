<?php
defined('ABSPATH') || exit;
const UTOU_SERIES_LEAGUES = array(39, 140, 135, 78, 61, 2, 340, 1, 3, 848, 45, 48, 143, 137, 81, 66, 88, 94, 40, 203, 144, 307, 17, 1129, 71, 128, 253);
function utou_series_rank(int $league): int
{
    $at = array_search($league, UTOU_SERIES_LEAGUES, true);
    return $at === false ? 99 : $at;
}

const UTOU_OVER_BANDS = array(
    array(40, 'Dưới 40%', 'Nghiêng hẳn về Xỉu'),
    array(48, '40–48%', 'Hơi nghiêng về Xỉu'),
    array(52, '48–52%', 'Hai cửa cân nhau'),
    array(60, '52–60%', 'Hơi nghiêng về Tài'),
    array(101, 'Trên 60%', 'Nghiêng hẳn về Tài'),
);

function utou_over_chance(array $m): float
{
    $over = 1 / max(1.01, (float) $m['odds']['ou'][1]);
    $under = 1 / max(1.01, (float) $m['odds']['ou'][2]);
    return 100 * $over / ($over + $under);
}

function utou_over_bands(array $pool): array
{
    $bands = array();
    foreach (utou_valid_quotes($pool, 'ou') as $m) {
        $chance = utou_over_chance($m);
        foreach (UTOU_OVER_BANDS as $i => [$top]) {
            if ($chance < $top) {
                $bands[$i][] = $m;
                break;
            }
        }
    }
    ksort($bands);
    return $bands;
}
