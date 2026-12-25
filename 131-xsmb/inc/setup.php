<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		add_theme_support( 'title-tag' );
	}
);

add_action(
	'after_setup_theme',
	static function (): void {
		remove_theme_support( 'widgets-block-editor' );
	},
	20
);

add_action(
	'widgets_init',
	static function (): void {
		$box = array(
			'before_widget' => '<section id="%1$s" class="smb-container %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="smb-container-hdr">',
			'after_title'   => '</h2>',
		);
		foreach ( smb_areas() as $id => [ $name, $desc ] ) {
			register_sidebar( array( 'id' => $id, 'name' => $name, 'description' => $desc ) + $box );
		}
		register_sidebar(
			array(
				'id'            => 'smb-footer',
				'name'          => 'Xổ số – Chân trang',
				'description'   => 'Mỗi widget là một cột chân trang, sau các cột menu.',
				'before_widget' => '<div id="%1$s" class="smb-lowerarea-vertical smb-lowerarea-w %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2>',
				'after_title'   => '</h2>',
			)
		);
	}
);
