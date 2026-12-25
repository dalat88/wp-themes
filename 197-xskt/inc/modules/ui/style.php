<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const SKT_COLOR_MAIN   = SKT_SITE['face']['main'];
const SKT_COLOR_ACCENT = SKT_SITE['face']['accent'];
const SKT_SHEETS       = array( 'fonts', 'app', 'shell' );
const SKT_PRELOAD      = SKT_SITE['face']['font'];

function skt_style(): string {
	return SKT_SITE['face']['side'];
}

function skt_areas(): array {
	return array(
		'skt-left'  => array( SKT_SITE['brand'] . ' – Cột phụ 1', 'Các khối hiện trước ở cột phụ.' ),
		'skt-right' => array( SKT_SITE['brand'] . ' – Cột phụ 2', 'Các khối nối tiếp ngay sau cột phụ 1.' ),
	);
}

add_filter( 'body_class', static fn( array $classes ): array => array_merge( $classes, array( 'skt-s-' . skt_style() ) ) );
