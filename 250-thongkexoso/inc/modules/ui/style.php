<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const TKX_COLOR_MAIN   = TKX_SITE['face']['main'];
const TKX_COLOR_ACCENT = TKX_SITE['face']['accent'];
const TKX_SHEETS       = array( 'fonts', 'app', 'shell' );
const TKX_PRELOAD      = TKX_SITE['face']['font'];

function tkx_style(): string {
	return TKX_SITE['face']['side'];
}

function tkx_areas(): array {
	return array(
		'tkx-left'  => array( TKX_SITE['brand'] . ' – Cột phụ 1', 'Các khối hiện trước ở cột phụ.' ),
		'tkx-right' => array( TKX_SITE['brand'] . ' – Cột phụ 2', 'Các khối nối tiếp ngay sau cột phụ 1.' ),
	);
}

add_filter( 'body_class', static fn( array $classes ): array => array_merge( $classes, array( 'tkx-s-' . tkx_style() ) ) );
