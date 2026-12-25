<?php
defined( 'ABSPATH' ) || exit;

function ckli_page_id( $key ) {
	$ids = (array) get_option( 'ckli_pages', [] );
	return (int) ( $ids[ $key ] ?? 0 );
}

function ckli_page_content_block() {
	if ( ! is_page() || is_front_page() || ckli_ctx()['id'] || 0 !== strpos( (string) get_page_template_slug( get_queried_object_id() ), 'templates/' ) ) {
		return;
	}
	$post = get_queried_object();
	if ( ! $post || '' === trim( $post->post_content ) ) {
		return;
	}
	echo '<section class="ckli-wrap ckli-page-copy"><div class="ckli-card ckli-prose">' . apply_filters( 'the_content', $post->post_content ) . '</div></section>';
}

function ckli_term_content_block() {
	if ( ! is_category() && ! is_tag() ) {
		return;
	}
	$desc = term_description();
	if ( '' === trim( wp_strip_all_tags( $desc ) ) ) {
		return;
	}
	echo '<section class="ckli-page-copy ckli-term-copy"><div class="ckli-card ckli-prose">' . wp_kses_post( wpautop( $desc ) ) . '</div></section>';
}

function ckli_article_cover(): string {
	if ( ! has_post_thumbnail() ) {
		return '';
	}
	$caption = wp_get_attachment_caption( get_post_thumbnail_id() );
	return '<figure class="ckli-cover">'
		. get_the_post_thumbnail( null, 'large', [ 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 100vw, 840px' ] )
		. ( $caption ? '<figcaption>' . esc_html( $caption ) . '</figcaption>' : '' ) . '</figure>';
}

add_shortcode( 'ckli_contact', function () {
	$rows = [];
	if ( $v = get_theme_mod( 'ckli_email' ) ) {
		$rows[] = '<li><strong>Email:</strong> <a href="mailto:' . esc_attr( antispambot( $v ) ) . '">' . esc_html( antispambot( $v ) ) . '</a></li>';
	}
	if ( $v = get_theme_mod( 'ckli_telegram' ) ) {
		$rows[] = '<li><strong>Telegram:</strong> <a href="' . esc_url( $v ) . '" rel="nofollow noopener" target="_blank">' . esc_html( $v ) . '</a></li>';
	}
	if ( $v = get_theme_mod( 'ckli_facebook' ) ) {
		$rows[] = '<li><strong>Facebook:</strong> <a href="' . esc_url( $v ) . '" rel="nofollow noopener" target="_blank">' . esc_html( $v ) . '</a></li>';
	}
	return $rows ? '<h3>Kênh liên hệ chính thức</h3><ul class="ckli-contact">' . implode( '', $rows ) . '</ul>' : '<p><em>Kênh liên hệ chính thức đang được cập nhật.</em></p>';
} );

add_action( 'ckli_content_imported', function ( $state ) {
	$files = ckli_content_files();
	$ids   = (array) get_option( 'ckli_pages', [] );
	foreach ( $files['pages'] as $slug => $page ) {
		$key = (string) ( $page['meta']['_ckli_page'] ?? '' );
		$id  = (int) ( $state['pages'][ $slug ] ?? 0 );
		if ( '' === $key || ! $id || 'publish' !== get_post_status( $id ) ) {
			continue;
		}
		$cur = (int) ( $ids[ $key ] ?? 0 );
		if ( ! $cur || 'publish' !== get_post_status( $cur ) || ckli_is_foreign( $cur ) ) {
			$ids[ $key ] = $id;
		}
	}
	update_option( 'ckli_pages', $ids, true );
	foreach ( $files['categories'] as $slug => $cat ) {
		$tid = (int) ( $state['cats'][ $slug ] ?? 0 );
		$t   = $tid ? get_term( $tid, 'category' ) : null;
		if ( ! $t instanceof WP_Term ) {
			continue;
		}
		$plain = static fn( $text ) => preg_replace( '/\s+/', '', html_entity_decode( wp_strip_all_tags( (string) $text ) ) );
		$desc  = trim( wp_strip_all_tags( $t->description ) );
		if ( ! empty( $cat['description'] ) && ( '' === $desc || ( ! str_contains( $t->description, '<h2' ) && $plain( $desc ) === $plain( ckli_content_fill( (string) $cat['description'] ) ) ) || 'Nhận định, soi kèo châu Á, tài xỉu, dự đoán tỉ số dựa trên dữ liệu BXH và phong độ.' === $desc ) ) {
			wp_update_term( $tid, 'category', [ 'description' => ckli_content_fill( (string) $cat['description'] ) ] );
		}
		if ( ! empty( $cat['kw'] ) && '' === (string) get_term_meta( $tid, 'rank_math_focus_keyword', true ) ) {
			update_term_meta( $tid, 'rank_math_focus_keyword', (string) $cat['kw'] );
		}
	}
} );

add_filter( 'ckli_content_state_init', function ( $state ) {
	$slugs = [];
	foreach ( ckli_content_files()['pages'] as $slug => $page ) {
		if ( ! empty( $page['meta']['_ckli_page'] ) ) {
			$slugs[ $page['meta']['_ckli_page'] ] = $slug;
		}
	}
	foreach ( (array) get_option( 'ckli_pages', [] ) as $key => $id ) {
		if ( isset( $slugs[ $key ] ) && (int) $id ) {
			$state['pages'][ $slugs[ $key ] ] = (int) $id;
		}
	}
	$state['posts'] += array_map( 'intval', (array) get_option( 'ckli_seed_posts', [] ) );
	return $state;
} );

add_filter(
	'theme_page_templates',
	static function ( $list ) {
		return $list + array(
			'templates/leagues.php' => 'CaKhia Lịch – Giải đấu',
			'templates/live.php' => 'CaKhia Lịch – Trực tiếp bóng đá',
			'templates/results.php' => 'CaKhia Lịch – Kết quả bóng đá',
			'templates/schedule.php' => 'CaKhia Lịch – Lịch thi đấu',
			'templates/standings.php' => 'CaKhia Lịch – Bảng xếp hạng',
			'templates/video.php' => 'CaKhia Lịch – Video bóng đá',
		);
	}
);
