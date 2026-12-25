<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function kqx_box( string $title, string $body, string $class = '' ): string {
	return '<section class="kqx-container' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">' . ( '' !== $title ? '<h2 class="kqx-container-hdg">' . esc_html( $title ) . '</h2>' : '' ) . $body . '</section>';
}

function kqx_box_more( string $label, string $url ): string {
	return '<a class="kqx-container-expand" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
}

function kqx_box_regions( string $pick ): array {
	return isset( kqx_regions()[ $pick ] ) ? array( $pick ) : array( 'mb', 'mt', 'mn' );
}

function kqx_box_region( array $o ): string {
	return isset( kqx_regions()[ $o['region'] ?? '' ] ) ? $o['region'] : 'mb';
}

function kqx_box_catalog(): array {
	$region_choice = array(
		'all' => 'Cả 3 miền',
		'mb'  => 'Miền Bắc',
		'mt'  => 'Miền Trung',
		'mn'  => 'Miền Nam',
	);
	$one_region = array_slice( $region_choice, 1 );
	return apply_filters(
		'kqx_boxes',
		array(
			'kqx_today'     => array( 'Hôm nay quay', 'Ba miền quay hôm nay: giờ quay, đếm ngược, các đài.', 'Hôm nay quay', 'kqx-left', array(), 'kqx_box_today' ),
			'kqx_weekdays'  => array( 'Kết quả theo thứ', 'Lối tắt XSMB/XSMT/XSMN theo thứ trong tuần.', 'Theo thứ', 'kqx-left', array(), 'kqx_box_weekdays' ),
			'kqx_provinces' => array( 'Danh sách đài', 'Các đài theo miền, đài quay hôm nay được tô màu.', '', 'kqx-left', array( 'region' => array( 'Miền', 'select', 'all', $region_choice ) ), 'kqx_box_provinces' ),
			'kqx_calendar'  => array( 'Lịch sổ kết quả', 'Lịch tháng: bấm ngày ra kết quả, chọn miền.', 'Sổ kết quả theo ngày', 'kqx-right', array(), 'kqx_box_calendar' ),
			'kqx_days'      => array( 'Kết quả các ngày gần đây', 'Danh sách ngày gần nhất, mỗi ngày 3 miền.', 'Kết quả 7 ngày', 'kqx-right', array( 'days' => array( 'Số ngày', 'number', 7, array( 3, 14 ) ) ), 'kqx_box_days' ),
			'kqx_specials'  => array( 'Đặc biệt mới nhất', 'Giải đặc biệt kỳ gần nhất của từng miền.', 'Đặc biệt mới nhất', 'kqx-right', array( 'region' => array( 'Miền', 'select', 'all', $region_choice ) ), 'kqx_box_specials' ),
			'kqx_hot'       => array( 'Lô về nhiều', 'Cặp số về nhiều nhất trong N kỳ.', 'Lô về nhiều XSMB · 30 kỳ', 'kqx-right', array( 'region' => array( 'Miền', 'select', 'mb', $one_region ), 'draws' => array( 'Số kỳ', 'number', 30, array( 10, 100 ) ) ), 'kqx_box_hot' ),
			'kqx_gan'       => array( 'Lô gan', 'Cặp số lâu chưa về.', 'Lô gan XSMB', 'kqx-right', array( 'region' => array( 'Miền', 'select', 'mb', $one_region ) ), 'kqx_box_gan' ),
			'kqx_jackpot'   => array( 'Jackpot Vietlott', 'Giá trị Jackpot Mega 6/45, Power 6/55, Lotto 5/35.', 'Jackpot Vietlott', 'kqx-right', array(), 'kqx_box_jackpot' ),
			'kqx_tools'     => array( 'Tiện ích xổ số', 'Lối tắt: dò vé, in vé, sổ mơ, quay thử…', 'Tiện ích', 'kqx-right', array(), 'kqx_box_tools' ),
		)
	);
}

function kqx_box_today( string $title ): string {
	$wd   = kqx_date_weekday( kqx_today() );
	$html = '<ol class="kqx-today">';
	foreach ( array( 'mn', 'mt', 'mb' ) as $region ) {
		$names = array_map( static fn( $s ) => '<a href="' . esc_url( kqx_url_province( $s ) ) . '">' . esc_html( kqx_t_province( $s, true ) ) . '</a>', kqx_schedule( $region, $wd ) );
		$html .= '<li class="kqx-today-i kqx-today-i-' . esc_attr( $region ) . '"><div class="kqx-today-hdg"><a href="' . esc_url( kqx_url_region( $region ) ) . '">' . esc_html( kqx_t_code( $region ) ) . '</a>' . kqx_phase_label( $region, true ) . '</div><p>' . implode( ', ', $names ) . '</p></li>';
	}
	return kqx_box( $title, $html . '</ol>' );
}

function kqx_box_weekdays( string $title ): string {
	$wd   = kqx_date_weekday( kqx_today() );
	$html = '<div class="kqx-weekstrip">';
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$html .= '<div class="kqx-weekstrip-level"><a class="kqx-weekstrip-c" href="' . esc_url( kqx_url_region( $region ) ) . '">' . esc_html( kqx_t_code( $region ) ) . '</a><div class="kqx-weekstrip-d">';
		foreach ( array_keys( kqx_weekdays() ) as $d ) {
			$html .= '<a href="' . esc_url( kqx_url_region_weekday( $region, $d ) ) . '"' . ( $d === $wd ? ' class="kqx-so-today"' : '' ) . ' title="' . esc_attr( kqx_t_code( $region ) . ' ' . kqx_t_weekday( $d ) ) . '">' . esc_html( kqx_t_weekday( $d, true ) ) . '</a>';
		}
		$html .= '</div></div>';
	}
	return kqx_box( $title, $html . '</div>' );
}

function kqx_box_provinces( string $title, array $o ): string {
	$wd      = kqx_date_weekday( kqx_today() );
	$html    = '';
	$regions = kqx_box_regions( (string) ( $o['region'] ?? 'all' ) );
	$title   = 1 === count( $regions ) ? $title : '';
	foreach ( $regions as $region ) {
		$provinces = kqx_region_provinces( $region );
		$html     .= '<details class="kqx-stationset kqx-stationset-' . esc_attr( $region ) . '" open><summary><span>' . esc_html( '' !== $title ? $title : 'Đài ' . kqx_t_region( $region ) ) . '</span><small>' . count( $provinces ) . '</small></summary><ul>';
		foreach ( $provinces as $slug => $p ) {
			$days  = implode( ', ', array_map( static fn( $d ) => kqx_t_weekday( $d, true ), $p['days'] ) );
			$html .= '<li' . ( in_array( $wd, $p['days'], true ) ? ' class="kqx-so-today"' : '' ) . '><a href="' . esc_url( kqx_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small>' . esc_html( $days ) . '</small></li>';
		}
		$html .= '</ul></details>';
	}
	return $html;
}

function kqx_box_calendar( string $title ): string {
	return kqx_box( $title, kqx_calendar() );
}

function kqx_box_days( string $title, array $o ): string {
	$n    = max( 3, min( 14, (int) ( $o['days'] ?? 7 ) ) );
	$html = '<ul class="kqx-weekbar">';
	for ( $i = 0; $i < $n; $i++ ) {
		$d     = kqx_date_shift( kqx_today(), -$i );
		$html .= '<li><a class="kqx-weekbar-d" href="' . esc_url( kqx_url_date( $d ) ) . '">' . esc_html( ( 0 === $i ? 'Hôm nay' : kqx_t_weekday( kqx_date_weekday( $d ), true ) ) . ' ' . kqx_t_date( $d, false ) ) . '</a>';
		foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
			$html .= '<a href="' . esc_url( kqx_url_region_date( $r, $d ) ) . '">' . esc_html( strtoupper( $r ) ) . '</a>';
		}
		$html .= '</li>';
	}
	return kqx_box( $title, $html . '</ul>' );
}

function kqx_box_specials( string $title, array $o ): string {
	$rows = '';
	foreach ( kqx_box_regions( (string) ( $o['region'] ?? 'all' ) ) as $region ) {
		$draw = kqx_region_last_complete( $region );
		if ( ! $draw ) {
			continue;
		}
		$rows .= '<li><div class="kqx-specialset-hdg"><a href="' . esc_url( kqx_url_region_date( $region, $draw['d'] ) ) . '">' . esc_html( kqx_t_code( $region ) ) . '</a><time>' . esc_html( kqx_t_date( $draw['d'] ) ) . '</time></div><ul>';
		foreach ( $draw['ps'] as $slug => $prizes ) {
			$sp    = kqx_column_special( (array) $prizes );
			$rows .= '<li><span>' . esc_html( 'mb' === $region ? 'Đặc biệt' : kqx_t_province( (string) $slug, true ) ) . '</span><b>' . kqx_sp_mark( $sp, 'em' ) . '</b></li>';
		}
		$rows .= '</ul></li>';
	}
	return '' === $rows ? '' : kqx_box( $title, '<ol class="kqx-specialset">' . $rows . '</ol>' );
}

function kqx_box_hot( string $title, array $o ): string {
	$region = kqx_box_region( $o );
	$draws  = max( 10, min( 100, (int) ( $o['draws'] ?? 30 ) ) );
	$freq   = kqx_stat_frequency( $region, $draws );
	if ( $freq['draws'] < 1 ) {
		return '';
	}
	$hot = $freq['counts'];
	arsort( $hot );
	$items = array();
	foreach ( array_slice( $hot, 0, 9, true ) as $l => $c ) {
		$items[ $l ] = $c . ' lần';
	}
	return kqx_box( $title, kqx_pair_grid( $items, 'kqx-so-hot' ) . kqx_box_more( 'Tần suất lô tô', kqx_url_stats( 'tan-suat-loto', $region ) ) );
}

function kqx_box_gan( string $title, array $o ): string {
	$region = kqx_box_region( $o );
	$gan    = kqx_stat_gan( $region );
	if ( ! $gan || -1 === reset( $gan )['gap'] ) {
		return '';
	}
	$items = array();
	foreach ( array_slice( $gan, 0, 9, true ) as $l => $row ) {
		$items[ $l ] = $row['gap'] . ' ngày';
	}
	return kqx_box( $title, kqx_pair_grid( $items ) . kqx_box_more( 'Bảng lô gan đầy đủ', kqx_url_stats( 'lo-gan', $region ) ) );
}

function kqx_box_jackpot( string $title ): string {
	$vl = '';
	foreach ( kqx_vl_games() as $game => $g ) {
		$v = kqx_vl_is( $game, 'jackpot' ) ? ( kqx_vl_draws( $game, 1 )[0] ?? null ) : null;
		if ( $v ) {
			$vl .= '<li><a href="' . esc_url( kqx_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . '</a><small>' . esc_html( kqx_t_date( $v['d'] ) ) . '</small><b>' . esc_html( kqx_t_money( $v['jackpot'] ) ) . '</b></li>';
		}
	}
	return '' === $vl ? '' : kqx_box( $title, '<ul class="kqx-prizepot">' . $vl . '</ul>' );
}

function kqx_box_tools( string $title ): string {
	$html = '<ul class="kqx-toolbar">';
	foreach (
		array(
			array( 'Dò vé số', kqx_url( 'do-ve-so' ) ),
			array( 'In vé số', kqx_url( 'in-ve-so' ) ),
			array( 'Sổ kết quả', kqx_url( 'so-ket-qua' ) ),
			array( 'Sổ mơ', kqx_url( 'so-mo' ) ),
			array( 'Quay thử', kqx_url( 'quay-thu-xo-so' ) ),
			array( 'Bảng đặc biệt', kqx_url_stats( 'giai-dac-biet', 'mb' ) ),
			array( 'Đầu đuôi', kqx_url_stats( 'dau-duoi', 'mb' ) ),
			array( 'Thống kê', kqx_url_stats() ),
			array( 'Lịch mở thưởng', kqx_url( 'lich-mo-thuong' ) ),
		) as [ $label, $url ]
	) {
		$html .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	return kqx_box( $title, $html . '</ul>' );
}

function kqx_box_render( string $id, array $instance = array() ): string {
	$c = kqx_box_catalog()[ $id ] ?? null;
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

class KQX_Box_Widget extends WP_Widget {

	private string $box;

	public function __construct( string $box ) {
		$c         = kqx_box_catalog()[ $box ];
		$this->box = $box;
		parent::__construct(
			$box,
			'Xổ số: ' . $c[0],
			array(
				'description'                 => $c[1],
				'classname'                   => 'kqx-w-' . $box,
				'customize_selective_refresh' => false,
			)
		);
	}

	public function widget( $args, $instance ): void {
		echo kqx_box_render( $this->box, (array) $instance );
	}

	public function form( $instance ): string {
		$c     = kqx_box_catalog()[ $this->box ];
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
		$c   = kqx_box_catalog()[ $this->box ];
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
		foreach ( array_keys( kqx_box_catalog() ) as $box ) {
			register_widget( new KQX_Box_Widget( $box ) );
		}
	}
);

function kqx_side_area( string $area ): string {
	if ( ! get_option( 'kqx_widgets_seeded' ) ) {
		$html = '';
		foreach ( kqx_box_catalog() as $id => $c ) {
			if ( $c[3] === $area ) {
				$html .= kqx_box_render( $id );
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
