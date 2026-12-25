<?php
defined( 'ABSPATH' ) || exit;
const SKTS_SERIES_LEAGUES = array(
	39, 140, 135, 78, 61, 2, 340, 1, 3, 848, 45, 48, 143, 137, 81, 66, 88, 94, 40, 203, 144, 307, 17, 1129, 71, 128,
	253
);

function skts_series_rank( int $league ): int {
	$at = array_search( $league, SKTS_SERIES_LEAGUES, true );
	return $at === false ? 99 : $at;
}
