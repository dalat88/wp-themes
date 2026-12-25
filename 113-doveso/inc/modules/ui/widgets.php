<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function dvs_box( string $title, string $body, string $class = '' ): string {
	return '<section class="dvs-crate' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">' . ( '' !== $title ? '<h2 class="dvs-crate-hx">' . esc_html( $title ) . '</h2>' : '' ) . $body . '</section>';
}

function dvs_box_more( string $label, string $url ): string {
	return '<a class="dvs-crate-others" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
}

function dvs_box_regions( string $pick ): array {
	return isset( dvs_regions()[ $pick ] ) ? array( $pick ) : array( 'mb', 'mt', 'mn' );
}

function dvs_box_region( array $o ): string {
	return isset( dvs_regions()[ $o['region'] ?? '' ] ) ? $o['region'] : 'mb';
}

function dvs_box_catalog(): array {
	$region_choice = array(
		'all' => 'Cả 3 miền',
		'mb'  => 'Miền Bắc',
		'mt'  => 'Miền Trung',
		'mn'  => 'Miền Nam',
	);
	$one_region = array_slice( $region_choice, 1 );
	return apply_filters(
		'dvs_boxes',
		array(
			'dvs_today'     => array( 'Hôm nay quay', 'Ba miền quay hôm nay: giờ quay, đếm ngược, các đài.', 'Hôm nay quay', 'dvs-left', array(), 'dvs_box_today' ),
			'dvs_weekdays'  => array( 'Kết quả theo thứ', 'Lối tắt XSMB/XSMT/XSMN theo thứ trong tuần.', 'Theo thứ', 'dvs-left', array(), 'dvs_box_weekdays' ),
			'dvs_provinces' => array( 'Danh sách đài', 'Các đài theo miền, đài quay hôm nay được tô màu.', '', 'dvs-left', array( 'region' => array( 'Miền', 'select', 'all', $region_choice ) ), 'dvs_box_provinces' ),
			'dvs_calendar'  => array( 'Lịch sổ kết quả', 'Lịch tháng: bấm ngày ra kết quả, chọn miền.', 'Sổ kết quả theo ngày', 'dvs-right', array(), 'dvs_box_calendar' ),
			'dvs_days'      => array( 'Kết quả các ngày gần đây', 'Danh sách ngày gần nhất, mỗi ngày 3 miền.', 'Kết quả 7 ngày', 'dvs-right', array( 'days' => array( 'Số ngày', 'number', 7, array( 3, 14 ) ) ), 'dvs_box_days' ),
			'dvs_specials'  => array( 'Đặc biệt mới nhất', 'Giải đặc biệt kỳ gần nhất của từng miền.', 'Đặc biệt mới nhất', 'dvs-right', array( 'region' => array( 'Miền', 'select', 'all', $region_choice ) ), 'dvs_box_specials' ),
			'dvs_hot'       => array( 'Lô về nhiều', 'Cặp số về nhiều nhất trong N kỳ.', 'Lô về nhiều XSMB · 30 kỳ', 'dvs-right', array( 'region' => array( 'Miền', 'select', 'mb', $one_region ), 'draws' => array( 'Số kỳ', 'number', 30, array( 10, 100 ) ) ), 'dvs_box_hot' ),
			'dvs_gan'       => array( 'Lô gan', 'Cặp số lâu chưa về.', 'Lô gan XSMB', 'dvs-right', array( 'region' => array( 'Miền', 'select', 'mb', $one_region ) ), 'dvs_box_gan' ),
			'dvs_jackpot'   => array( 'Jackpot Vietlott', 'Giá trị Jackpot Mega 6/45, Power 6/55, Lotto 5/35.', 'Jackpot Vietlott', 'dvs-right', array(), 'dvs_box_jackpot' ),
			'dvs_tools'     => array( 'Tiện ích xổ số', 'Lối tắt: dò vé, in vé, sổ mơ, quay thử…', 'Tiện ích', 'dvs-right', array(), 'dvs_box_tools' ),
		)
	);
}

function dvs_box_today( string $title ): string {
	$wd   = dvs_date_weekday( dvs_today() );
	$html = '<ol class="dvs-today">';
	foreach ( array( 'mn', 'mt', 'mb' ) as $region ) {
		$names = array_map( static fn( $s ) => '<a href="' . esc_url( dvs_url_province( $s ) ) . '">' . esc_html( dvs_t_province( $s, true ) ) . '</a>', dvs_schedule( $region, $wd ) );
		$html .= '<li class="dvs-today-i dvs-today-i-' . esc_attr( $region ) . '"><div class="dvs-today-hx"><a href="' . esc_url( dvs_url_region( $region ) ) . '">' . esc_html( dvs_t_code( $region ) ) . '</a>' . dvs_phase_label( $region, true ) . '</div><p>' . implode( ', ', $names ) . '</p></li>';
	}
	return dvs_box( $title, $html . '</ol>' );
}

function dvs_box_weekdays( string $title ): string {
	$wd   = dvs_date_weekday( dvs_today() );
	$html = '<div class="dvs-weekgrid">';
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$html .= '<div class="dvs-weekgrid-degree"><a class="dvs-weekgrid-c" href="' . esc_url( dvs_url_region( $region ) ) . '">' . esc_html( dvs_t_code( $region ) ) . '</a><div class="dvs-weekgrid-d">';
		foreach ( array_keys( dvs_weekdays() ) as $d ) {
			$html .= '<a href="' . esc_url( dvs_url_region_weekday( $region, $d ) ) . '"' . ( $d === $wd ? ' class="dvs-can-today"' : '' ) . ' title="' . esc_attr( dvs_t_code( $region ) . ' ' . dvs_t_weekday( $d ) ) . '">' . esc_html( dvs_t_weekday( $d, true ) ) . '</a>';
		}
		$html .= '</div></div>';
	}
	return dvs_box( $title, $html . '</div>' );
}

function dvs_box_provinces( string $title, array $o ): string {
	$wd      = dvs_date_weekday( dvs_today() );
	$html    = '';
	$regions = dvs_box_regions( (string) ( $o['region'] ?? 'all' ) );
	$title   = 1 === count( $regions ) ? $title : '';
	foreach ( $regions as $region ) {
		$provinces = dvs_region_provinces( $region );
		$html     .= '<details class="dvs-gathering dvs-gathering-' . esc_attr( $region ) . '" open><summary><span>' . esc_html( '' !== $title ? $title : 'Đài ' . dvs_t_region( $region ) ) . '</span><small>' . count( $provinces ) . '</small></summary><ul>';
		foreach ( $provinces as $slug => $p ) {
			$days  = implode( ', ', array_map( static fn( $d ) => dvs_t_weekday( $d, true ), $p['days'] ) );
			$html .= '<li' . ( in_array( $wd, $p['days'], true ) ? ' class="dvs-can-today"' : '' ) . '><a href="' . esc_url( dvs_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small>' . esc_html( $days ) . '</small></li>';
		}
		$html .= '</ul></details>';
	}
	return $html;
}

function dvs_box_calendar( string $title ): string {
	return dvs_box( $title, dvs_calendar() );
}

function dvs_box_days( string $title, array $o ): string {
	$n    = max( 3, min( 14, (int) ( $o['days'] ?? 7 ) ) );
	$html = '<ul class="dvs-dates">';
	for ( $i = 0; $i < $n; $i++ ) {
		$d     = dvs_date_shift( dvs_today(), -$i );
		$html .= '<li><a class="dvs-dates-d" href="' . esc_url( dvs_url_date( $d ) ) . '">' . esc_html( ( 0 === $i ? 'Hôm nay' : dvs_t_weekday( dvs_date_weekday( $d ), true ) ) . ' ' . dvs_t_date( $d, false ) ) . '</a>';
		foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
			$html .= '<a href="' . esc_url( dvs_url_region_date( $r, $d ) ) . '">' . esc_html( strtoupper( $r ) ) . '</a>';
		}
		$html .= '</li>';
	}
	return dvs_box( $title, $html . '</ul>' );
}

function dvs_box_specials( string $title, array $o ): string {
	$rows = '';
	foreach ( dvs_box_regions( (string) ( $o['region'] ?? 'all' ) ) as $region ) {
		$draw = dvs_region_last_complete( $region );
		if ( ! $draw ) {
			continue;
		}
		$rows .= '<li><div class="dvs-firstprizes-hx"><a href="' . esc_url( dvs_url_region_date( $region, $draw['d'] ) ) . '">' . esc_html( dvs_t_code( $region ) ) . '</a><time>' . esc_html( dvs_t_date( $draw['d'] ) ) . '</time></div><ul>';
		foreach ( $draw['ps'] as $slug => $prizes ) {
			$sp    = dvs_column_special( (array) $prizes );
			$rows .= '<li><span>' . esc_html( 'mb' === $region ? 'Đặc biệt' : dvs_t_province( (string) $slug, true ) ) . '</span><b>' . dvs_sp_mark( $sp, 'em' ) . '</b></li>';
		}
		$rows .= '</ul></li>';
	}
	return '' === $rows ? '' : dvs_box( $title, '<ol class="dvs-firstprizes">' . $rows . '</ol>' );
}

function dvs_box_hot( string $title, array $o ): string {
	$region = dvs_box_region( $o );
	$draws  = max( 10, min( 100, (int) ( $o['draws'] ?? 30 ) ) );
	$freq   = dvs_stat_frequency( $region, $draws );
	if ( $freq['draws'] < 1 ) {
		return '';
	}
	$hot = $freq['counts'];
	arsort( $hot );
	$items = array();
	foreach ( array_slice( $hot, 0, 9, true ) as $l => $c ) {
		$items[ $l ] = $c . ' lần';
	}
	return dvs_box( $title, dvs_pair_grid( $items, 'dvs-can-hot' ) . dvs_box_more( 'Tần suất lô tô', dvs_url_stats( 'tan-suat-loto', $region ) ) );
}

function dvs_box_gan( string $title, array $o ): string {
	$region = dvs_box_region( $o );
	$gan    = dvs_stat_gan( $region );
	if ( ! $gan || -1 === reset( $gan )['gap'] ) {
		return '';
	}
	$items = array();
	foreach ( array_slice( $gan, 0, 9, true ) as $l => $row ) {
		$items[ $l ] = $row['gap'] . ' ngày';
	}
	return dvs_box( $title, dvs_pair_grid( $items ) . dvs_box_more( 'Bảng lô gan đầy đủ', dvs_url_stats( 'lo-gan', $region ) ) );
}

function dvs_box_jackpot( string $title ): string {
	$vl = '';
	foreach ( dvs_vl_games() as $game => $g ) {
		$v = dvs_vl_is( $game, 'jackpot' ) ? ( dvs_vl_draws( $game, 1 )[0] ?? null ) : null;
		if ( $v ) {
			$vl .= '<li><a href="' . esc_url( dvs_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . '</a><small>' . esc_html( dvs_t_date( $v['d'] ) ) . '</small><b>' . esc_html( dvs_t_money( $v['jackpot'] ) ) . '</b></li>';
		}
	}
	return '' === $vl ? '' : dvs_box( $title, '<ul class="dvs-prizepot">' . $vl . '</ul>' );
}

function dvs_box_tools( string $title ): string {
	$html = '<ul class="dvs-toolkit">';
	foreach (
		array(
			array( 'Dò vé số', dvs_url( 'do-ve-so' ) ),
			array( 'In vé số', dvs_url( 'in-ve-so' ) ),
			array( 'Sổ kết quả', dvs_url( 'so-ket-qua' ) ),
			array( 'Sổ mơ', dvs_url( 'so-mo' ) ),
			array( 'Quay thử', dvs_url( 'quay-thu-xo-so' ) ),
			array( 'Bảng đặc biệt', dvs_url_stats( 'giai-dac-biet', 'mb' ) ),
			array( 'Đầu đuôi', dvs_url_stats( 'dau-duoi', 'mb' ) ),
			array( 'Thống kê', dvs_url_stats() ),
			array( 'Lịch mở thưởng', dvs_url( 'lich-mo-thuong' ) ),
		) as [ $label, $url ]
	) {
		$html .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	return dvs_box( $title, $html . '</ul>' );
}

function dvs_box_render( string $id, array $instance = array() ): string {
	$c = dvs_box_catalog()[ $id ] ?? null;
	if ( ! $c ) {
		return '';
	}
	$title = array_key_exists( 'title', $instance ) ? (string) $instance['title'] : $c[2];
	$o     = array();
	foreach ( $c[4] as $name => $f ) {
		$o[ $name ] = $instance[ $name ] ?? $f[2];
	}
	return (string) call_user_func( $c[5], $title, $o );
}

class DVS_Box_Widget extends WP_Widget {

	private string $box;

	public function __construct( string $box ) {
		$c         = dvs_box_catalog()[ $box ];
		$this->box = $box;
		parent::__construct(
			$box,
			'Xổ số: ' . $c[0],
			array(
				'description'                 => $c[1],
				'classname'                   => 'dvs-w-' . $box,
				'customize_selective_refresh' => false,
			)
		);
	}

	public function widget( $args, $instance ): void {
		echo dvs_box_render( $this->box, (array) $instance );
	}

	public function form( $instance ): string {
		$c     = dvs_box_catalog()[ $this->box ];
		$title = array_key_exists( 'title', (array) $instance ) ? (string) $instance['title'] : $c[2];
		echo '<p><label for="' . esc_attr( $this->get_field_id( 'title' ) ) . '">Tiêu đề</label><input class="widefat" id="' . esc_attr( $this->get_field_id( 'title' ) ) . '" name="' . esc_attr( $this->get_field_name( 'title' ) ) . '" type="text" value="' . esc_attr( $title ) . '"></p>';
		foreach ( $c[4] as $name => [ $label, $type, $default, $choices ] ) {
			$v  = $instance[ $name ] ?? $default;
			$id = $this->get_field_id( $name );
			echo '<p><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label> ';
			if ( 'select' === $type ) {
				echo '<select class="widefat" id="' . esc_attr( $id ) . '" name="' . esc_attr( $this->get_field_name( $name ) ) . '">';
				foreach ( $choices as $k => $text ) {
					echo '<option value="' . esc_attr( $k ) . '"' . selected( (string) $v, (string) $k, false ) . '>' . esc_html( $text ) . '</option>';
				}
				echo '</select>';
			} else {
				echo '<input class="tiny-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $this->get_field_name( $name ) ) . '" type="number" min="' . (int) $choices[0] . '" max="' . (int) $choices[1] . '" value="' . (int) $v . '">';
			}
			echo '</p>';
		}
		return 'form';
	}

	public function update( $new_instance, $old_instance ): array {
		$c   = dvs_box_catalog()[ $this->box ];
		$out = array( 'title' => sanitize_text_field( (string) ( $new_instance['title'] ?? '' ) ) );
		foreach ( $c[4] as $name => [ , $type, $default, $choices ] ) {
			$v            = $new_instance[ $name ] ?? $default;
			$out[ $name ] = 'select' === $type
				? ( isset( $choices[ $v ] ) ? (string) $v : $default )
				: max( (int) $choices[0], min( (int) $choices[1], (int) $v ) );
		}
		return $out;
	}
}

add_action(
	'widgets_init',
	static function (): void {
		foreach ( array_keys( dvs_box_catalog() ) as $box ) {
			register_widget( new DVS_Box_Widget( $box ) );
		}
	}
);

function dvs_side_area( string $area ): string {
	if ( ! get_option( 'dvs_widgets_seeded' ) ) {
		$html = '';
		foreach ( dvs_box_catalog() as $id => $c ) {
			if ( $c[3] === $area ) {
				$html .= dvs_box_render( $id );
			}
		}
		return $html;
	}
	if ( ! is_active_sidebar( $area ) ) {
		return '';
	}
	ob_start();
	dynamic_sidebar( $area );
	return (string) ob_get_clean();
}
