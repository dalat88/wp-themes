<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const KQX_COLOR_MAIN   = KQX_SITE['face']['main'];
const KQX_COLOR_ACCENT = KQX_SITE['face']['accent'];
const KQX_SHEETS       = array( 'fonts', 'app', 'shell' );
const KQX_PRELOAD      = KQX_SITE['face']['font'];

function kqx_style(): string {
	return KQX_SITE['face']['side'];
}

function kqx_areas(): array {
	return array(
		'kqx-left'  => array( KQX_SITE['brand'] . ' – Cột phụ 1', 'Các khối hiện trước ở cột phụ.' ),
		'kqx-right' => array( KQX_SITE['brand'] . ' – Cột phụ 2', 'Các khối nối tiếp ngay sau cột phụ 1.' ),
	);
}

add_filter( 'body_class', static fn( array $classes ): array => array_merge( $classes, array( 'kqx-s-' . kqx_style() ) ) );
