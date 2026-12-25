<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const SMN_COLOR_MAIN   = SMN_SITE['face']['main'];
const SMN_COLOR_ACCENT = SMN_SITE['face']['accent'];
const SMN_SHEETS       = array( 'fonts', 'app', 'shell' );
const SMN_PRELOAD      = SMN_SITE['face']['font'];

function smn_style(): string {
	return SMN_SITE['face']['side'];
}

function smn_areas(): array {
	return array(
		'smn-left'  => array( SMN_SITE['brand'] . ' – Cột phụ 1', 'Các khối hiện trước ở cột phụ.' ),
		'smn-right' => array( SMN_SITE['brand'] . ' – Cột phụ 2', 'Các khối nối tiếp ngay sau cột phụ 1.' ),
	);
}

add_filter( 'body_class', static fn( array $classes ): array => array_merge( $classes, array( 'smn-s-' . smn_style() ) ) );
