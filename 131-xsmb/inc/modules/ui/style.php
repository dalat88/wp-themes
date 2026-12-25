<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const SMB_COLOR_MAIN   = SMB_SITE['face']['main'];
const SMB_COLOR_ACCENT = SMB_SITE['face']['accent'];
const SMB_SHEETS       = array( 'fonts', 'app', 'shell' );
const SMB_PRELOAD      = SMB_SITE['face']['font'];

function smb_style(): string {
	return SMB_SITE['face']['side'];
}

function smb_areas(): array {
	return array(
		'smb-left'  => array( SMB_SITE['brand'] . ' – Cột phụ 1', 'Các khối hiện trước ở cột phụ.' ),
		'smb-right' => array( SMB_SITE['brand'] . ' – Cột phụ 2', 'Các khối nối tiếp ngay sau cột phụ 1.' ),
	);
}

add_filter( 'body_class', static fn( array $classes ): array => array_merge( $classes, array( 'smb-s-' . smb_style() ) ) );
