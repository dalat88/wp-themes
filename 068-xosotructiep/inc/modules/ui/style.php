<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const XTT_COLOR_MAIN   = XTT_SITE['face']['main'];
const XTT_COLOR_ACCENT = XTT_SITE['face']['accent'];
const XTT_SHEETS       = array( 'fonts', 'app', 'shell' );
const XTT_PRELOAD      = XTT_SITE['face']['font'];

function xtt_style(): string {
	return XTT_SITE['face']['side'];
}

function xtt_areas(): array {
	return array(
		'xtt-left'  => array( XTT_SITE['brand'] . ' – Cột phụ 1', 'Các khối hiện trước ở cột phụ.' ),
		'xtt-right' => array( XTT_SITE['brand'] . ' – Cột phụ 2', 'Các khối nối tiếp ngay sau cột phụ 1.' ),
	);
}

add_filter( 'body_class', static fn( array $classes ): array => array_merge( $classes, array( 'xtt-s-' . xtt_style() ) ) );
