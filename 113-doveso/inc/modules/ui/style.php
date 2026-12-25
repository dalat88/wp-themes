<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const DVS_COLOR_MAIN   = DVS_SITE['face']['main'];
const DVS_COLOR_ACCENT = DVS_SITE['face']['accent'];
const DVS_SHEETS       = array( 'fonts', 'app', 'shell' );
const DVS_PRELOAD      = DVS_SITE['face']['font'];

function dvs_style(): string {
	return DVS_SITE['face']['side'];
}

function dvs_areas(): array {
	return array(
		'dvs-left'  => array( DVS_SITE['brand'] . ' – Cột phụ 1', 'Các khối hiện trước ở cột phụ.' ),
		'dvs-right' => array( DVS_SITE['brand'] . ' – Cột phụ 2', 'Các khối nối tiếp ngay sau cột phụ 1.' ),
	);
}

add_filter( 'body_class', static fn( array $classes ): array => array_merge( $classes, array( 'dvs-s-' . dvs_style() ) ) );
