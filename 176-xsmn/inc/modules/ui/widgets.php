<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smn_box( string $title, string $body, string $class = '' ): string {
	return '<section class="smn-container' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">' . ( '' !== $title ? '<h2 class="smn-container-hh">' . esc_html( $title ) . '</h2>' : '' ) . $body . '</section>';
}

function smn_box_more( string $label, string $url ): string {
	return '<a class="smn-container-extra" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
}

function smn_box_regions( string $pick ): array {
	return isset( smn_regions()[ $pick ] ) ? array( $pick ) : array( 'mb', 'mt', 'mn' );
}

function smn_box_region( array $o ): string {
	return isset( smn_regions()[ $o['region'] ?? '' ] ) ? $o['region'] : 'mb';
}

function smn_box_catalog(): array {
	$region_choice = array(
		'all' => 'Cả 3 miền',
		'mb'  => 'Miền Bắc',
		'mt'  => 'Miền Trung',
		'mn'  => 'Miền Nam',
	);
	$one_region = array_slice( $region_choice, 1 );
	return apply_filters(
		'smn_boxes',
		array(
			'smn_today'     => array( 'Hôm nay quay', 'Ba miền quay hôm nay: giờ quay, đếm ngược, các đài.', 'Hôm nay quay', 'smn-left', array(), 'smn_box_today' ),
			'smn_weekdays'  => array( 'Kết quả theo thứ', 'Lối tắt XSMB/XSMT/XSMN theo thứ trong tuần.', 'Theo thứ', 'smn-left', array(), 'smn_box_weekdays' ),
			'smn_provinces' => array( 'Danh sách đài', 'Các đài theo miền, đài quay hôm nay được tô màu.', '', 'smn-left', array( 'region' => array( 'Miền', 'select', 'all', $region_choice ) ), 'smn_box_provinces' ),
			'smn_calendar'  => array( 'Lịch sổ kết quả', 'Lịch tháng: bấm ngày ra kết quả, chọn miền.', 'Sổ kết quả theo ngày', 'smn-right', array(), 'smn_box_calendar' ),
			'smn_days'      => array( 'Kết quả các ngày gần đây', 'Danh sách ngày gần nhất, mỗi ngày 3 miền.', 'Kết quả 7 ngày', 'smn-right', array( 'days' => array( 'Số ngày', 'number', 7, array( 3, 14 ) ) ), 'smn_box_days' ),
			'smn_specials'  => array( 'Đặc biệt mới nhất', 'Giải đặc biệt kỳ gần nhất của từng miền.', 'Đặc biệt mới nhất', 'smn-right', array( 'region' => array( 'Miền', 'select', 'all', $region_choice ) ), 'smn_box_specials' ),
			'smn_hot'       => array( 'Lô về nhiều', 'Cặp số về nhiều nhất trong N kỳ.', 'Lô về nhiều XSMB · 30 kỳ', 'smn-right', array( 'region' => array( 'Miền', 'select', 'mb', $one_region ), 'draws' => array( 'Số kỳ', 'number', 30, array( 10, 100 ) ) ), 'smn_box_hot' ),
			'smn_gan'       => array( 'Lô gan', 'Cặp số lâu chưa về.', 'Lô gan XSMB', 'smn-right', array( 'region' => array( 'Miền', 'select', 'mb', $one_region ) ), 'smn_box_gan' ),
			'smn_jackpot'   => array( 'Jackpot Vietlott', 'Giá trị Jackpot Mega 6/45, Power 6/55, Lotto 5/35.', 'Jackpot Vietlott', 'smn-right', array(), 'smn_box_jackpot' ),
			'smn_tools'     => array( 'Tiện ích xổ số', 'Lối tắt: dò vé, in vé, sổ mơ, quay thử…', 'Tiện ích', 'smn-right', array(), 'smn_box_tools' ),
		)
	);
}

function smn_box_today( string $title ): string {
	$wd   = smn_date_weekday( smn_today() );
	$html = '<ol class="smn-today">';
	foreach ( array( 'mn', 'mt', 'mb' ) as $region ) {
		$names = array_map( static fn( $s ) => '<a href="' . esc_url( smn_url_province( $s ) ) . '">' . esc_html( smn_t_province( $s, true ) ) . '</a>', smn_schedule( $region, $wd ) );
		$html .= '<li class="smn-today-i smn-today-i-' . esc_attr( $region ) . '"><div class="smn-today-hh"><a href="' . esc_url( smn_url_region( $region ) ) . '">' . esc_html( smn_t_code( $region ) ) . '</a>' . smn_phase_label( $region, true ) . '</div><p>' . implode( ', ', $names ) . '</p></li>';
	}
	return smn_box( $title, $html . '</ol>' );
}

function smn_box_weekdays( string $title ): string {
	$wd   = smn_date_weekday( smn_today() );
	$html = '<div class="smn-weekrow">';
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$html .= '<div class="smn-weekrow-class"><a class="smn-weekrow-c" href="' . esc_url( smn_url_region( $region ) ) . '">' . esc_html( smn_t_code( $region ) ) . '</a><div class="smn-weekrow-d">';
		foreach ( array_keys( smn_weekdays() ) as $d ) {
			$html .= '<a href="' . esc_url( smn_url_region_weekday( $region, $d ) ) . '"' . ( $d === $wd ? ' class="smn-can-today"' : '' ) . ' title="' . esc_attr( smn_t_code( $region ) . ' ' . smn_t_weekday( $d ) ) . '">' . esc_html( smn_t_weekday( $d, true ) ) . '</a>';
		}
		$html .= '</div></div>';
	}
	return smn_box( $title, $html . '</div>' );
}

function smn_box_provinces( string $title, array $o ): string {
	$wd      = smn_date_weekday( smn_today() );
	$html    = '';
	$regions = smn_box_regions( (string) ( $o['region'] ?? 'all' ) );
	$title   = 1 === count( $regions ) ? $title : '';
	foreach ( $regions as $region ) {
		$provinces = smn_region_provinces( $region );
		$html     .= '<details class="smn-bunch smn-bunch-' . esc_attr( $region ) . '" open><summary><span>' . esc_html( '' !== $title ? $title : 'Đài ' . smn_t_region( $region ) ) . '</span><small>' . count( $provinces ) . '</small></summary><ul>';
		foreach ( $provinces as $slug => $p ) {
			$days  = implode( ', ', array_map( static fn( $d ) => smn_t_weekday( $d, true ), $p['days'] ) );
			$html .= '<li' . ( in_array( $wd, $p['days'], true ) ? ' class="smn-can-today"' : '' ) . '><a href="' . esc_url( smn_url_province( $slug ) ) . '">' . esc_html( $p['name'] ) . '</a><small>' . esc_html( $days ) . '</small></li>';
		}
		$html .= '</ul></details>';
	}
	return $html;
}

function smn_box_calendar( string $title ): string {
	return smn_box( $title, smn_calendar() );
}

function smn_box_days( string $title, array $o ): string {
	$n    = max( 3, min( 14, (int) ( $o['days'] ?? 7 ) ) );
	$html = '<ul class="smn-dates">';
	for ( $i = 0; $i < $n; $i++ ) {
		$d     = smn_date_shift( smn_today(), -$i );
		$html .= '<li><a class="smn-dates-d" href="' . esc_url( smn_url_date( $d ) ) . '">' . esc_html( ( 0 === $i ? 'Hôm nay' : smn_t_weekday( smn_date_weekday( $d ), true ) ) . ' ' . smn_t_date( $d, false ) ) . '</a>';
		foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
			$html .= '<a href="' . esc_url( smn_url_region_date( $r, $d ) ) . '">' . esc_html( strtoupper( $r ) ) . '</a>';
		}
		$html .= '</li>';
	}
	return smn_box( $title, $html . '</ul>' );
}

function smn_box_specials( string $title, array $o ): string {
	$rows = '';
	foreach ( smn_box_regions( (string) ( $o['region'] ?? 'all' ) ) as $region ) {
		$draw = smn_region_last_complete( $region );
		if ( ! $draw ) {
			continue;
		}
		$rows .= '<li><div class="smn-specialset-hh"><a href="' . esc_url( smn_url_region_date( $region, $draw['d'] ) ) . '">' . esc_html( smn_t_code( $region ) ) . '</a><time>' . esc_html( smn_t_date( $draw['d'] ) ) . '</time></div><ul>';
		foreach ( $draw['ps'] as $slug => $prizes ) {
			$sp    = smn_column_special( (array) $prizes );
			$rows .= '<li><span>' . esc_html( 'mb' === $region ? 'Đặc biệt' : smn_t_province( (string) $slug, true ) ) . '</span><b>' . smn_sp_mark( $sp, 'em' ) . '</b></li>';
		}
		$rows .= '</ul></li>';
	}
	return '' === $rows ? '' : smn_box( $title, '<ol class="smn-specialset">' . $rows . '</ol>' );
}

function smn_box_hot( string $title, array $o ): string {
	$region = smn_box_region( $o );
	$draws  = max( 10, min( 100, (int) ( $o['draws'] ?? 30 ) ) );
	$freq   = smn_stat_frequency( $region, $draws );
	if ( $freq['draws'] < 1 ) {
		return '';
	}
	$hot = $freq['counts'];
	arsort( $hot );
	$items = array();
	foreach ( array_slice( $hot, 0, 9, true ) as $l => $c ) {
		$items[ $l ] = $c . ' lần';
	}
	return smn_box( $title, smn_pair_grid( $items, 'smn-can-hot' ) . smn_box_more( 'Tần suất lô tô', smn_url_stats( 'tan-suat-loto', $region ) ) );
}

function smn_box_gan( string $title, array $o ): string {
	$region = smn_box_region( $o );
	$gan    = smn_stat_gan( $region );
	if ( ! $gan || -1 === reset( $gan )['gap'] ) {
		return '';
	}
	$items = array();
	foreach ( array_slice( $gan, 0, 9, true ) as $l => $row ) {
		$items[ $l ] = $row['gap'] . ' ngày';
	}
	return smn_box( $title, smn_pair_grid( $items ) . smn_box_more( 'Bảng lô gan đầy đủ', smn_url_stats( 'lo-gan', $region ) ) );
}

function smn_box_jackpot( string $title ): string {
	$vl = '';
	foreach ( smn_vl_games() as $game => $g ) {
		$v = smn_vl_is( $game, 'jackpot' ) ? ( smn_vl_draws( $game, 1 )[0] ?? null ) : null;
		if ( $v ) {
			$vl .= '<li><a href="' . esc_url( smn_url_vietlott( $game ) ) . '">' . esc_html( $g['name'] ) . '</a><small>' . esc_html( smn_t_date( $v['d'] ) ) . '</small><b>' . esc_html( smn_t_money( $v['jackpot'] ) ) . '</b></li>';
		}
	}
	return '' === $vl ? '' : smn_box( $title, '<ul class="smn-toppot">' . $vl . '</ul>' );
}

function smn_box_tools( string $title ): string {
	$html = '<ul class="smn-toolbar">';
	foreach (
		array(
			array( 'Dò vé số', smn_url( 'do-ve-so' ) ),
			array( 'In vé số', smn_url( 'in-ve-so' ) ),
			array( 'Sổ kết quả', smn_url( 'so-ket-qua' ) ),
			array( 'Sổ mơ', smn_url( 'so-mo' ) ),
			array( 'Quay thử', smn_url( 'quay-thu-xo-so' ) ),
			array( 'Bảng đặc biệt', smn_url_stats( 'giai-dac-biet', 'mb' ) ),
			array( 'Đầu đuôi', smn_url_stats( 'dau-duoi', 'mb' ) ),
			array( 'Thống kê', smn_url_stats() ),
			array( 'Lịch mở thưởng', smn_url( 'lich-mo-thuong' ) ),
		) as [ $label, $url ]
	) {
		$html .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	return smn_box( $title, $html . '</ul>' );
}

function smn_box_render( string $id, array $instance = array() ): string {
	$c = smn_box_catalog()[ $id ] ?? null;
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

class SMN_Box_Widget extends WP_Widget {

	private string $box;

	public function __construct( string $box ) {
		$c         = smn_box_catalog()[ $box ];
		$this->box = $box;
		parent::__construct(
			$box,
			'Xổ số: ' . $c[0],
			array(
				'description'                 => $c[1],
				'classname'                   => 'smn-w-' . $box,
				'customize_selective_refresh' => false,
			)
		);
	}

	public function widget( $args, $instance ): void {
		echo smn_box_render( $this->box, (array) $instance );
	}

	public function form( $instance ): string {
		$c     = smn_box_catalog()[ $this->box ];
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
		$c   = smn_box_catalog()[ $this->box ];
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
		foreach ( array_keys( smn_box_catalog() ) as $box ) {
			register_widget( new SMN_Box_Widget( $box ) );
		}
	}
);

function smn_side_area( string $area ): string {
	if ( ! get_option( 'smn_widgets_seeded' ) ) {
		$html = '';
		foreach ( smn_box_catalog() as $id => $c ) {
			if ( $c[3] === $area ) {
				$html .= smn_box_render( $id );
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
