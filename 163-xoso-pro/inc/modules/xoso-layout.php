<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function generate_xoso_page_link( $path ) {
	$page = generate_xoso_pillar_page( trim( $path, '/' ) );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}

function generate_xoso_category_link( $slug ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	$link = $term ? get_term_link( $term ) : home_url( '/' . $slug . '/' );
	return is_wp_error( $link ) ? home_url( '/' ) : $link;
}

function generate_xoso_render_editorial_content( $post_id = 0 ) {
	$post_id = $post_id ?: get_queried_object_id();
	$post_id = (int) apply_filters( 'generate_xoso_editorial_content_id', $post_id );
	$post = $post_id ? get_post( $post_id ) : null;

	if ( ! $post || ! in_array( $post->post_type, array( 'page', 'post' ), true ) ) {
		return;
	}

	if ( '' === trim( $post->post_content ) ) {
		if ( current_user_can( 'edit_post', $post_id ) ) {
			?>
			<section class="xp-editorial-content xp-editorial-content-empty" aria-label="Nội dung biên tập">
				<p>Khung nội dung WordPress của trang này đang trống. <a href="<?php echo esc_url( get_edit_post_link( $post_id ) ); ?>">Thêm nội dung trong trình soạn thảo</a>.</p>
			</section>
			<?php
		}
		return;
	}

	$content = apply_filters( 'the_content', $post->post_content );
	?>
	<section class="xp-editorial-content entry-content" aria-label="Nội dung biên tập">
		<?php echo $content; ?>
	</section>
	<?php
}

function generate_xoso_finish_api_layout( $post_id = 0 ) {
	do_action( 'generate_after_primary_content_area' );
	if ( function_exists( 'generate_construct_sidebars' ) ) {
		generate_construct_sidebars();
	} elseif ( function_exists( 'get_sidebar' ) ) {
		get_sidebar();
	}
	generate_xoso_render_editorial_content( $post_id );
}

function generate_xoso_render_archive_description() {
	if ( is_tag() || ( ! is_category() && ! is_tax() ) ) {
		return;
	}

	$description = term_description();
	if ( '' === trim( wp_strip_all_tags( $description ) ) ) {
		return;
	}
	?>
	<section class="xp-editorial-content xp-editorial-content-archive entry-content" aria-label="Giới thiệu chuyên mục">
		<?php echo wp_kses_post( $description ); ?>
	</section>
	<?php
}
add_action( 'generate_before_main_content', 'generate_xoso_render_archive_description', 5 );

function generate_xoso_limit_editorial_archives( $query ) {
	if ( is_admin() || ! $query instanceof WP_Query || ! $query->is_main_query() || $query->is_feed() ) {
		return;
	}
	if ( function_exists( 'generate_xoso_is_rest_request' ) && generate_xoso_is_rest_request() ) {
		return;
	}
	if ( $query->is_author() || $query->is_category() ) {
		$query->set( 'posts_per_page', 12 );
		$query->set( 'ignore_sticky_posts', true );
	}
}
add_action( 'pre_get_posts', 'generate_xoso_limit_editorial_archives', 20 );

function generate_xoso_render_author_profile() {
	if ( ! is_author() ) {
		return;
	}
	$author = get_queried_object();
	if ( ! $author instanceof WP_User ) {
		return;
	}
	$name = trim( (string) $author->display_name );
	$description = trim( wp_strip_all_tags( (string) get_user_meta( $author->ID, 'description', true ) ) );
	$count = isset( $GLOBALS['wp_query']->found_posts )
		? (int) $GLOBALS['wp_query']->found_posts
		: (int) count_user_posts( $author->ID, 'post', true );
	if ( ! $description ) {
		$description = 'Phụ trách biên tập, tổng hợp và kiểm tra các nội dung xổ số được đăng tải trên website.';
	}
	?>
	<section class="xp-author-profile" aria-labelledby="xp-author-name">
		<div class="xp-author-profile-avatar">
			<?php echo get_avatar( $author->ID, 112, '', $name, array( 'class' => 'xp-author-avatar', 'loading' => 'lazy' ) ); ?>
		</div>
		<div class="xp-author-profile-copy">
			<span class="xp-author-profile-eyebrow">HỒ SƠ TÁC GIẢ</span>
			<h2 id="xp-author-name"><?php echo esc_html( $name ?: 'Ban biên tập' ); ?></h2>
			<p><?php echo esc_html( $description ); ?></p>
			<div class="xp-author-profile-meta"><span><strong><?php echo esc_html( number_format_i18n( $count ) ); ?></strong> bài viết</span><span>Biên tập nội dung</span></div>
		</div>
	</section>
	<?php
}
add_action( 'generate_before_main_content', 'generate_xoso_render_author_profile', 4 );

function generate_xoso_render_post_cards( $posts ) {
	if ( ! $posts ) {
		return;
	}
	echo '<div class="xp-post-cards">';
	foreach ( array_values( $posts ) as $index => $post ) {
		$url = get_permalink( $post );
		$image = get_the_post_thumbnail( $post, 'medium_large', array(
			'alt' => get_the_title( $post ),
			'loading' => $index ? 'lazy' : 'eager',
			'sizes' => '(max-width: 640px) 100vw, 330px',
		) + ( $index ? array() : array( 'fetchpriority' => 'high' ) ) );
		?>
		<article class="xp-post-card">
			<?php if ( $image ) : ?>
				<a class="xp-post-card-image" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php echo $image; ?></a>
			<?php endif; ?>
			<div class="xp-post-card-body">
				<h2><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h2>
				<p><?php echo esc_html( wp_trim_words( get_the_excerpt( $post ), 24 ) ); ?></p>
				<time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y H:i', $post ) ); ?></time>
			</div>
		</article>
		<?php
	}
	echo '</div>';
}

function generate_xoso_render_latest_cards( $count = 6 ) {
	$posts = get_posts( array( 'numberposts' => $count ) );
	if ( $posts ) {
		echo '<h2 class="xp-latest-title">Bài viết mới nhất</h2>';
		generate_xoso_render_post_cards( $posts );
	}
}

function generate_xoso_single_cover() {
	if ( ! is_singular( 'post' ) || ! has_post_thumbnail() || generate_xoso_is_prediction_content() ) {
		return;
	}
	$caption = wp_get_attachment_caption( get_post_thumbnail_id() );
	echo '<figure class="xp-single-cover">';
	the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 768px) 100vw, 700px' ) );
	echo $caption ? '<figcaption>' . esc_html( $caption ) . '</figcaption>' : '';
	echo '</figure>';
}
add_action( 'generate_after_entry_header', 'generate_xoso_single_cover', 12 );

function generate_xoso_render_tag_archive_intro() {
	if ( ! is_tag() ) {
		return;
	}
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term ) {
		return;
	}
	$description = trim( wp_strip_all_tags( term_description( $term ) ) );
	if ( ! $description && function_exists( 'generate_xoso_seo_tag_catalog' ) ) {
		$description = (string) ( generate_xoso_seo_tag_catalog()[ $term->slug ][1] ?? '' );
	}
	if ( ! $description ) {
		$description = 'Tổng hợp bài viết ' . $term->name
			. ' mới nhất, được sắp xếp theo thời gian để thuận tiện theo dõi dữ liệu, nhận định và thông tin xổ số liên quan.';
	}
	$related = get_terms( array(
		'taxonomy' => 'post_tag',
		'hide_empty' => true,
		'exclude' => array( (int) $term->term_id ),
		'number' => 8,
		'orderby' => 'count',
		'order' => 'DESC',
	) );
	$count = isset( $GLOBALS['wp_query']->found_posts ) ? (int) $GLOBALS['wp_query']->found_posts : (int) $term->count;
	?>
	<section class="xp-tag-archive-intro" aria-label="Giới thiệu thẻ <?php echo esc_attr( $term->name ); ?>">
		<nav class="xp-tag-breadcrumb" aria-label="Đường dẫn"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a><span aria-hidden="true">/</span><span>Thẻ <?php echo esc_html( $term->name ); ?></span></nav>
		<div class="xp-tag-archive-copy">
			<div><small>CHỦ ĐỀ XỔ SỐ</small><strong><?php echo esc_html( $term->name ); ?></strong><p><?php echo esc_html( $description ); ?></p></div>
			<span class="xp-tag-count"><b><?php echo esc_html( number_format_i18n( $count ) ); ?></b><span>bài viết</span></span>
		</div>
		<?php if ( ! is_wp_error( $related ) && $related ) : ?>
			<nav class="xp-related-tags" aria-label="Chủ đề liên quan"><span>Chủ đề liên quan</span><?php foreach ( $related as $related_term ) : ?><a href="<?php echo esc_url( get_term_link( $related_term ) ); ?>">#<?php echo esc_html( $related_term->name ); ?></a><?php endforeach; ?></nav>
		<?php endif; ?>
	</section>
	<?php
}
add_action( 'generate_before_main_content', 'generate_xoso_render_tag_archive_intro', 6 );

function generate_xoso_provinces() {
	return array(
		'xsmn' => array(
			'an-giang' => 'An Giang',
			'bac-lieu' => 'Bạc Liêu',
			'ben-tre' => 'Bến Tre',
			'binh-duong' => 'Bình Dương',
			'binh-phuoc' => 'Bình Phước',
			'binh-thuan' => 'Bình Thuận',
			'ca-mau' => 'Cà Mau',
			'can-tho' => 'Cần Thơ',
			'da-lat' => 'Đà Lạt',
			'dong-nai' => 'Đồng Nai',
			'dong-thap' => 'Đồng Tháp',
			'hau-giang' => 'Hậu Giang',
			'tp-ho-chi-minh' => 'TP. Hồ Chí Minh',
			'kien-giang' => 'Kiên Giang',
			'long-an' => 'Long An',
			'soc-trang' => 'Sóc Trăng',
			'tay-ninh' => 'Tây Ninh',
			'tien-giang' => 'Tiền Giang',
			'tra-vinh' => 'Trà Vinh',
			'vinh-long' => 'Vĩnh Long',
			'vung-tau' => 'Vũng Tàu',
		),
		'xsmt' => array(
			'binh-dinh' => 'Bình Định',
			'da-nang' => 'Đà Nẵng',
			'dak-lak' => 'Đắk Lắk',
			'dak-nong' => 'Đắk Nông',
			'gia-lai' => 'Gia Lai',
			'khanh-hoa' => 'Khánh Hòa',
			'kon-tum' => 'Kon Tum',
			'ninh-thuan' => 'Ninh Thuận',
			'phu-yen' => 'Phú Yên',
			'quang-binh' => 'Quảng Bình',
			'quang-nam' => 'Quảng Nam',
			'quang-ngai' => 'Quảng Ngãi',
			'quang-tri' => 'Quảng Trị',
			'thua-thien-hue' => 'Thừa Thiên Huế',
		),
	);
}

function generate_xoso_province_codes() {
	return array(
		'an-giang' => 'xsag',
		'bac-lieu' => 'xsbl',
		'ben-tre' => 'xsbt',
		'binh-duong' => 'xsbd',
		'binh-phuoc' => 'xsbp',
		'binh-thuan' => 'xsbth',
		'ca-mau' => 'xscm',
		'can-tho' => 'xsct',
		'da-lat' => 'xsdl',
		'dong-nai' => 'xsdn',
		'dong-thap' => 'xsdt',
		'hau-giang' => 'xshg',
		'tp-ho-chi-minh' => 'xshcm',
		'kien-giang' => 'xskg',
		'long-an' => 'xsla',
		'soc-trang' => 'xsst',
		'tay-ninh' => 'xstn',
		'tien-giang' => 'xstg',
		'tra-vinh' => 'xstv',
		'vinh-long' => 'xsvl',
		'vung-tau' => 'xsvt',
		'binh-dinh' => 'xsbdi',
		'da-nang' => 'xsdng',
		'dak-lak' => 'xsdlk',
		'dak-nong' => 'xsdno',
		'gia-lai' => 'xsgl',
		'khanh-hoa' => 'xskh',
		'kon-tum' => 'xskt',
		'ninh-thuan' => 'xsnt',
		'phu-yen' => 'xspy',
		'quang-binh' => 'xsqb',
		'quang-nam' => 'xsqnm',
		'quang-ngai' => 'xsqng',
		'quang-tri' => 'xsqt',
		'thua-thien-hue' => 'xstth',
	);
}

function generate_xoso_province_url( $region, $slug, $view = 'result' ) {
	$codes = generate_xoso_province_codes();
	$code = isset( $codes[ $slug ] ) ? $codes[ $slug ] : '';

	if ( ! $code ) {
		return home_url( '/' );
	}

	if ( 'result' === $view ) {
		return home_url( '/' . $region . '/' . $code . '-xo-so-' . $slug . '/' );
	}

	return home_url( '/' . $view . '-' . $code . '/' );
}

function generate_xoso_sidebar_menu_trees() {
	$province_groups = array();
	foreach ( generate_xoso_provinces() as $region => $provinces ) {
		$province_groups[ $region ] = array();
		foreach ( $provinces as $slug => $label ) {
			$province_groups[ $region ][] = array(
				'label' => $label,
				'url' => generate_xoso_province_url( $region, $slug )
			);
		}
	}

	return array(
		'left' => array(
			array(
				'label' => 'Kết quả xổ số',
				'url' => home_url( '/' ),
				'children' => array(
					array( 'label' => 'Xổ số miền Bắc', 'url' => generate_xoso_page_link( 'xsmb-xo-so-mien-bac' ) ),
					array( 'label' => 'Xổ số miền Nam', 'url' => generate_xoso_page_link( 'xsmn-xo-so-mien-nam' ) ),
					array( 'label' => 'Xổ số miền Trung', 'url' => generate_xoso_page_link( 'xsmt-xo-so-mien-trung' ) ),
					array( 'label' => 'Xổ số Vietlott', 'url' => generate_xoso_page_link( 'vietlott' ) ),
				)
			),
			generate_xoso_weekday_sidebar_menu_node(),
			array(
				'label' => 'Xổ số miền Nam',
				'url' => generate_xoso_page_link( 'xsmn-xo-so-mien-nam' ),
				'children' => $province_groups['xsmn']
			),
			array(
				'label' => 'Xổ số miền Trung',
				'url' => generate_xoso_page_link( 'xsmt-xo-so-mien-trung' ),
				'children' => $province_groups['xsmt']
			),
		),
		'right' => array(
			generate_xoso_daily_tools_sidebar_node(),
			array(
				'label' => 'Thống kê',
				'url' => generate_xoso_page_link( 'thong-ke' ),
				'children' => array(
					array( 'label' => 'Sổ kết quả xổ số', 'url' => generate_xoso_page_link( 'so-ket-qua' ) ),
					array(
						'label' => 'Thống kê đặc biệt',
						'url' => generate_xoso_page_link( 'thong-ke/giai-dac-biet' )
					),
					array( 'label' => 'Thống kê giải nhất', 'url' => generate_xoso_page_link( 'thong-ke/giai-nhat' ) ),
					array( 'label' => 'Lô gan', 'url' => generate_xoso_page_link( 'thong-ke/lo-gan' ) ),
					array( 'label' => 'Tần suất lô tô', 'url' => generate_xoso_page_link( 'thong-ke/tan-suat' ) ),
					array(
						'label' => 'Tần suất cặp lô tô',
						'url' => generate_xoso_page_link( 'thong-ke/tan-suat-cap' )
					),
					array( 'label' => 'Đầu đuôi lô tô', 'url' => generate_xoso_page_link( 'thong-ke/dau-duoi' ) ),
					array(
						'label' => 'Đầu đuôi đặc biệt',
						'url' => generate_xoso_page_link( 'thong-ke/dau-duoi-dac-biet' )
					),
					array( 'label' => 'Tổng đặc biệt', 'url' => generate_xoso_page_link( 'thong-ke/tong' ) ),
					array( 'label' => 'Câm đầu / đuôi', 'url' => generate_xoso_page_link( 'thong-ke/dau-duoi' ) ),
					array( 'label' => 'Lô rơi', 'url' => generate_xoso_page_link( 'thong-ke/lo-roi' ) ),
					array( 'label' => 'Lô kép', 'url' => generate_xoso_page_link( 'thong-ke/lo-kep' ) ),
					array(
						'label' => 'Thống kê Mega 6/45',
						'url' => generate_xoso_page_link( 'thong-ke/tan-suat-mega-645' )
					),
					array(
						'label' => 'Thống kê Power 6/55',
						'url' => generate_xoso_page_link( 'thong-ke/tan-suat-power-655' )
					),
				)
			),
			array(
				'label' => 'Thống kê cầu',
				'url' => generate_xoso_page_link( 'thong-ke-cau' ),
				'children' => array(
					array( 'label' => 'Cầu bạch thủ', 'url' => generate_xoso_page_link( 'thong-ke-cau/cau-bach-thu' ) ),
					array( 'label' => 'Cầu đặc biệt', 'url' => generate_xoso_page_link( 'thong-ke-cau/cau-dac-biet' ) ),
					array( 'label' => 'Cầu lô trượt', 'url' => generate_xoso_page_link( 'thong-ke-cau/cau-lo-truot' ) ),
					array( 'label' => 'Cầu hai nháy', 'url' => generate_xoso_page_link( 'thong-ke-cau/cau-hai-nhay' ) ),
					array( 'label' => 'Cầu theo thứ', 'url' => generate_xoso_page_link( 'thong-ke-cau/cau-theo-thu' ) ),
				)
			),
			array( 'label' => 'Tin xổ số', 'url' => generate_xoso_category_link( 'tin-xo-so' ) ),
			array( 'label' => 'Sổ mơ', 'url' => generate_xoso_category_link( 'so-mo' ) ),
		),
	);
}

function generate_xoso_daily_tools_sidebar_node() {
	$prediction = array( array( 'label' => 'Dự đoán XSMB', 'url' => generate_xoso_category_link( 'du-doan-xsmb' ) ) );
	$trial = array( array( 'label' => 'Quay thử XSMB', 'url' => generate_xoso_page_link( 'quay-thu-xsmb' ) ) );
	$schedule = function_exists( 'generate_xoso_today_province_schedule' )
		? generate_xoso_today_province_schedule()
		: array();
	$groups = generate_xoso_provinces();

	foreach ( $schedule as $region => $provinces ) {
		foreach ( $provinces as $province ) {
			$label = $groups[ $region ][ $province ] ?? generate_xoso_live_place_label( $province );
			$code = strtoupper( generate_xoso_province_codes()[ $province ] ?? $label );
			$prediction[] = array(
				'label' => 'Dự đoán ' . $code,
				'url' => generate_xoso_province_url( $region, $province, 'du-doan' )
			);
			$trial[] = array(
				'label' => 'Quay thử ' . $code,
				'url' => generate_xoso_province_url( $region, $province, 'quay-thu' )
			);
		}
	}

	return array(
		'label' => 'Công cụ xổ số',
		'url' => generate_xoso_category_link( 'du-doan' ),
		'position' => 1,
		'xoso_managed' => 'daily_tools_tabs',
		'children' => array(
			array( 'label' => 'Dự đoán', 'url' => generate_xoso_category_link( 'du-doan' ), 'children' => $prediction ),
			array( 'label' => 'Quay thử', 'url' => generate_xoso_page_link( 'quay-thu' ), 'children' => $trial ),
		),
	);
}

function generate_xoso_sidebar_news_posts() {
	static $posts = null;
	if ( null !== $posts ) {
		return $posts;
	}
	$posts = array();
	$term = get_term_by( 'slug', 'tin-xo-so', 'category' );
	if ( ! $term ) {
		return $posts;
	}
	$query = array(
		'category__in' => array( (int) $term->term_id ),
		'posts_per_page' => 1,
		'post_status' => 'publish',
		'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ),
		'ignore_sticky_posts' => true,
		'no_found_rows' => true,
		'update_post_term_cache' => false,
	);
	$latest = get_posts( $query );
	if ( ! $latest ) {
		return $posts;
	}
	$date = get_post_datetime( $latest[0] );
	if ( ! $date ) {
		return $posts;
	}
	$query['posts_per_page'] = 8;
	$query['date_query'] = array( array(
		'year' => (int) $date->format( 'Y' ),
		'month' => (int) $date->format( 'm' ),
		'day' => (int) $date->format( 'd' ),
		'column' => 'post_date',
	) );
	$posts = get_posts( $query );
	return $posts;
}

function generate_xoso_sidebar_news_cards() {
	$posts = generate_xoso_sidebar_news_posts();
	if ( ! $posts ) {
		return '';
	}

	$output = '<ul class="sub-menu xp-sidebar-news" aria-label="Tin xổ số trong ngày đăng mới nhất, tối đa 8 bài">';
	foreach ( $posts as $post ) {
		$image = function_exists( 'generate_xoso_prediction_image_html' )
			? generate_xoso_prediction_image_html( $post->ID, 'thumbnail', 'xp-sidebar-news-image' )
			: '';
		$output .= '<li class="xp-sidebar-news-card"><a href="' . esc_url( get_permalink( $post ) ) . '">';
		$output .= '<span class="xp-sidebar-news-thumb">' . $image . '</span>';
		$output .= '<span class="xp-sidebar-news-copy"><strong>' . esc_html( get_the_title( $post ) )
			. '</strong><small>Tin xổ số · ' . esc_html( get_the_date( 'd/m/Y', $post ) ) . '</small></span>';
		$output .= '</a></li>';
	}
	$output .= '</ul>';
	return $output;
}

function generate_xoso_is_sidebar_news_item( $item ) {
	if ( ! is_object( $item ) ) {
		return false;
	}
	$title = trim( wp_strip_all_tags( (string) ( $item->title ?? '' ) ) );
	$url = untrailingslashit( (string) ( $item->url ?? '' ) );
	return 'Tin xổ số' === $title || $url === untrailingslashit( generate_xoso_category_link( 'tin-xo-so' ) );
}

class Generate_Xoso_Sidebar_Menu_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item_output = '';
		parent::start_el( $item_output, $data_object, $depth, $args, $current_object_id );
		if ( 0 === (int) $depth ) {
			$item_output = preg_replace(
				'/<a\b[^>]*>(.*?)<\/a>/s',
				'<h2 class="xp-sidebar-heading">$1</h2>',
				$item_output,
				1
			);
		}
		$output .= $item_output;
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		if ( 0 === (int) $depth && generate_xoso_is_sidebar_news_item( $data_object ) ) {
			$output .= generate_xoso_sidebar_news_cards();
		}
		parent::end_el( $output, $data_object, $depth, $args );
	}
}

function generate_xoso_sidebar_nav_menu_args( $args ) {
	$menu = wp_get_nav_menu_object( $args['menu'] ?? 0 );
	if ( $menu && ! is_wp_error( $menu ) && 'Sidebar Xổ Số Phải' === $menu->name ) {
		$args['walker'] = new Generate_Xoso_Sidebar_Menu_Walker();
	}
	return $args;
}
add_filter( 'wp_nav_menu_args', 'generate_xoso_sidebar_nav_menu_args', 30 );

function generate_xoso_sidebar_daily_tools_class( $classes, $item, $args, $depth ) {
	if (
		0 === (int) $depth && 'daily_tools_tabs' === get_post_meta( $item->ID, '_generate_xoso_sidebar_managed', true )
	) {
		$classes[] = 'xp-sidebar-tabs-source';
	}
	return array_values( array_unique( $classes ) );
}
add_filter( 'nav_menu_css_class', 'generate_xoso_sidebar_daily_tools_class', 30, 4 );

function generate_xoso_cleanup_legacy_prediction_menu_links() {
	if ( '1' === get_option( 'generate_xoso_prediction_sidebar_schema' ) ) {
		return;
	}
	$menu = wp_get_nav_menu_object( 'Sidebar Xổ Số Phải' );
	if ( ! $menu || is_wp_error( $menu ) || ! generate_xoso_acquire_sidebar_lock( 'prediction_sidebar_cleanup' ) ) {
		return;
	}

	try {
		$items = (wp_get_nav_menu_items( $menu->term_id, array( 'post_status' => 'any' ) ) ?: array());
		$news_id = 0;
		foreach ( $items as $item ) {
			if ( 0 === (int) $item->menu_item_parent && generate_xoso_is_sidebar_news_item( $item ) ) {
				$news_id = (int) $item->ID;
				break;
			}
		}
		if ( $news_id ) {
			foreach ( $items as $item ) {
				if ( $news_id !== (int) $item->menu_item_parent ) {
					continue;
				}
				$post_id = url_to_postid( (string) $item->url );
				if (
					$post_id
						&& function_exists( 'generate_xoso_is_prediction_post' )
						&& generate_xoso_is_prediction_post( $post_id )
				) {
					wp_delete_post( $item->ID, true );
				}
			}
		}
		update_option( 'generate_xoso_prediction_sidebar_schema', '1', false );
	} finally {
		generate_xoso_release_sidebar_lock( 'prediction_sidebar_cleanup' );
	}
}
add_action( 'admin_init', 'generate_xoso_cleanup_legacy_prediction_menu_links', 34 );

function generate_xoso_weekday_sidebar_menu_node() {
	return array(
		'label' => 'Xổ số theo thứ',
		'url' => generate_xoso_page_link( 'xo-so-thu-2' ),
		'children' => array(
			array( 'label' => 'Xổ số Thứ 2', 'url' => generate_xoso_page_link( 'xo-so-thu-2' ) ),
			array( 'label' => 'Xổ số Thứ 3', 'url' => generate_xoso_page_link( 'xo-so-thu-3' ) ),
			array( 'label' => 'Xổ số Thứ 4', 'url' => generate_xoso_page_link( 'xo-so-thu-4' ) ),
			array( 'label' => 'Xổ số Thứ 5', 'url' => generate_xoso_page_link( 'xo-so-thu-5' ) ),
			array( 'label' => 'Xổ số Thứ 6', 'url' => generate_xoso_page_link( 'xo-so-thu-6' ) ),
			array( 'label' => 'Xổ số Thứ 7', 'url' => generate_xoso_page_link( 'xo-so-thu-7' ) ),
			array( 'label' => 'Xổ số Chủ nhật', 'url' => generate_xoso_page_link( 'xo-so-chu-nhat' ) ),
		),
	);
}

function generate_xoso_acquire_sidebar_lock( $name, $ttl = 300 ) {
	$key = 'generate_xoso_sidebar_lock_' . sanitize_key( $name );
	$now = time();
	$existing = (int) get_option( $key, 0 );

	if ( $existing && $existing > $now - absint( $ttl ) ) {
		return false;
	}

	if ( $existing ) {
		delete_option( $key );
	}

	return add_option( $key, (string) $now, '', false );
}

function generate_xoso_release_sidebar_lock( $name ) {
	delete_option( 'generate_xoso_sidebar_lock_' . sanitize_key( $name ) );
}

function generate_xoso_find_sidebar_menu_node( $menu_id, $parent_id, $label, $url ) {
	$label = trim( wp_strip_all_tags( (string) $label ) );
	$url = untrailingslashit( (string) $url );

	foreach ( (wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) ) ?: array()) as $item ) {
		if ( (int) $item->menu_item_parent !== (int) $parent_id ) {
			continue;
		}
		if (
			$label === trim( wp_strip_all_tags( (string) $item->title ) )
				&& $url === untrailingslashit( (string) $item->url )
		) {
			return (int) $item->ID;
		}
	}

	return 0;
}

function generate_xoso_add_sidebar_menu_nodes( $menu_id, $nodes, $parent_id = 0, $managed = '' ) {
	foreach ( $nodes as $node ) {
		$node_managed = isset( $node['xoso_managed'] ) ? sanitize_key( $node['xoso_managed'] ) : $managed;
		$item_id = generate_xoso_find_sidebar_menu_node( $menu_id, $parent_id, $node['label'], $node['url'] );
		$item_data = array(
			'menu-item-title' => $node['label'],
			'menu-item-url' => $node['url'],
			'menu-item-parent-id' => $parent_id,
			'menu-item-status' => 'publish',
			'menu-item-type' => 'custom',
		);
		if ( isset( $node['position'] ) ) {
			$item_data['menu-item-position'] = absint( $node['position'] );
		}
		$item_id = wp_update_nav_menu_item( $menu_id, $item_id, $item_data );
		if ( ! is_wp_error( $item_id ) && $node_managed ) {
			update_post_meta( $item_id, '_generate_xoso_sidebar_managed', $node_managed );
		}
		if ( ! is_wp_error( $item_id ) && ! empty( $node['children'] ) ) {
			generate_xoso_add_sidebar_menu_nodes( $menu_id, $node['children'], $item_id, $node_managed );
		}
	}
}

function generate_xoso_dedupe_sidebar_menu_items( $menu_id ) {
	$changed = false;

	do {
		$pass_changed = false;
		$items = (wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) ) ?: array());
		$seen = array();

		foreach ( $items as $item ) {
			$key = (int) $item->menu_item_parent . '|'
				. md5(
					trim( wp_strip_all_tags( (string) $item->title ) ) . '|' . untrailingslashit( (string) $item->url )
				);
			if ( ! isset( $seen[ $key ] ) ) {
				$seen[ $key ] = (int) $item->ID;
				continue;
			}

			$survivor_id = $seen[ $key ];
			foreach ( $items as $child ) {
				if ( (int) $child->menu_item_parent === (int) $item->ID ) {
					update_post_meta( $child->ID, '_menu_item_menu_item_parent', $survivor_id );
				}
			}
			wp_delete_post( $item->ID, true );
			$pass_changed = true;
			$changed = true;
			break;
		}
	} while ( $pass_changed );

	return $changed;
}

function generate_xoso_dedupe_sidebar_menu_widgets( $sidebar_id, $menu_id ) {
	$instances = (array) get_option( 'widget_nav_menu', array() );
	$sidebars = (array) wp_get_sidebars_widgets();
	$widgets = (array) ( $sidebars[ $sidebar_id ] ?? array() );
	$inactive = (array) ( $sidebars['wp_inactive_widgets'] ?? array() );
	$clean = array();
	$kept = false;
	$changed = false;

	foreach ( $widgets as $widget_id ) {
		$is_target = preg_match( '/^nav_menu-(\d+)$/', (string) $widget_id, $matches )
			&& (int) ( $instances[ (int) $matches[1] ]['nav_menu'] ?? 0 ) === (int) $menu_id;

		if ( $is_target && $kept ) {
			if ( ! in_array( $widget_id, $inactive, true ) ) {
				$inactive[] = $widget_id;
			}
			$changed = true;
			continue;
		}
		if ( in_array( $widget_id, $clean, true ) ) {
			$changed = true;
			continue;
		}

		$clean[] = $widget_id;
		$kept = $kept || $is_target;
	}

	if ( $changed ) {
		$sidebars[ $sidebar_id ] = $clean;
		$sidebars['wp_inactive_widgets'] = array_values( array_diff( array_unique( $inactive ), $clean ) );
		wp_set_sidebars_widgets( $sidebars );
	}

	return $changed;
}

function generate_xoso_assign_sidebar_menu_widget( $sidebar_id, $menu_id ) {
	$instances = get_option( 'widget_nav_menu', array( '_multiwidget' => 1 ) );
	$number = 0;
	foreach ( $instances as $instance_number => $instance ) {
		if ( is_array( $instance ) && (int) ( $instance['nav_menu'] ?? 0 ) === (int) $menu_id ) {
			$number = (int) $instance_number;
			break;
		}
	}
	if ( ! $number ) {
		$numbers = array_filter( array_map( 'intval', array_keys( $instances ) ) );
		$number = $numbers ? max( $numbers ) + 1 : 2;
		$instances[ $number ] = array( 'title' => '', 'nav_menu' => (int) $menu_id );
		$instances['_multiwidget'] = 1;
		update_option( 'widget_nav_menu', $instances );
	}

	$sidebars = (array) wp_get_sidebars_widgets();
	$target_widget = 'nav_menu-' . $number;
	$inactive = isset( $sidebars['wp_inactive_widgets'] ) ? (array) $sidebars['wp_inactive_widgets'] : array();
	foreach ( (array) ( $sidebars[ $sidebar_id ] ?? array() ) as $widget_id ) {
		if ( $target_widget !== $widget_id && ! in_array( $widget_id, $inactive, true ) ) {
			$inactive[] = $widget_id;
		}
	}
	foreach ( $sidebars as $registered_sidebar => $widgets ) {
		if ( is_array( $widgets ) ) {
			$sidebars[ $registered_sidebar ] = array_values( array_diff( $widgets, array( $target_widget ) ) );
		}
	}
	$sidebars['wp_inactive_widgets'] = array_values( array_diff( $inactive, array( $target_widget ) ) );
	$sidebars[ $sidebar_id ] = array( $target_widget );
	wp_set_sidebars_widgets( $sidebars );
}

function generate_xoso_sidebar_has_only_core_starter_blocks( $sidebar_id ) {
	$sidebars = (array) wp_get_sidebars_widgets();
	$widgets = (array) ( $sidebars[ $sidebar_id ] ?? array() );
	$blocks = (array) get_option( 'widget_block', array() );
	if ( ! $widgets ) {
		return false;
	}

	$starter_blocks = array( 'wp:search', 'wp:latest-posts', 'wp:latest-comments', 'wp:archives', 'wp:categories' );
	foreach ( $widgets as $widget_id ) {
		if ( ! preg_match( '/^block-(\d+)$/', (string) $widget_id, $matches ) ) {
			return false;
		}
		$content = (string) ( $blocks[ (int) $matches[1] ]['content'] ?? '' );
		if ( false !== strpos( $content, 'xp-' ) ) {
			return false;
		}
		$known = false;
		foreach ( $starter_blocks as $block_name ) {
			if ( false !== strpos( $content, '<!-- ' . $block_name ) ) {
				$known = true;
				break;
			}
		}
		if ( ! $known ) {
			return false;
		}
	}
	return true;
}

function generate_xoso_replace_core_starter_sidebars() {
	$config = array( 'Sidebar Xổ Số Trái' => 'sidebar-2', 'Sidebar Xổ Số Phải' => 'sidebar-1' );
	foreach ( $config as $menu_name => $sidebar_id ) {
		if ( ! generate_xoso_sidebar_has_only_core_starter_blocks( $sidebar_id ) ) {
			continue;
		}
		$menu = wp_get_nav_menu_object( $menu_name );
		if ( $menu && ! is_wp_error( $menu ) ) {
			generate_xoso_assign_sidebar_menu_widget( $sidebar_id, (int) $menu->term_id );
		}
	}
}

function generate_xoso_sidebar_menus_valid() {
	foreach ( array( 'Sidebar Xổ Số Trái', 'Sidebar Xổ Số Phải' ) as $menu_name ) {
		$menu = wp_get_nav_menu_object( $menu_name );
		if ( ! $menu || is_wp_error( $menu ) || 1 > (int) $menu->count ) {
			return false;
		}
	}
	return true;
}

function generate_xoso_sidebar_is_blank( $sidebar_id ) {
	$sidebars = (array) wp_get_sidebars_widgets();
	$widgets = (array) ( $sidebars[ $sidebar_id ] ?? array() );
	$menus = (array) get_option( 'widget_nav_menu', array() );
	foreach ( $widgets as $widget_id ) {
		if ( ! preg_match( '/^nav_menu-(\d+)$/', (string) $widget_id, $matches ) ) {
			return false;
		}
		$menu = wp_get_nav_menu_object( (int) ( $menus[ (int) $matches[1] ]['nav_menu'] ?? 0 ) );
		if ( $menu && ! is_wp_error( $menu ) ) {
			return false;
		}
	}
	return true;
}

function generate_xoso_sidebars_ready() {
	return generate_xoso_sidebar_menus_valid()
		&& ! generate_xoso_sidebar_is_blank( 'sidebar-1' )
		&& ! generate_xoso_sidebar_is_blank( 'sidebar-2' );
}

function generate_xoso_sync_wordpress_sidebars( $restore_empty = false ) {
	if ( is_admin() && ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if (
		1 <= (int) get_option( 'generate_xoso_sidebar_schema_version' )
			&& generate_xoso_sidebars_ready()
			&& ! $restore_empty
	) {
		return;
	}
	if ( ! generate_xoso_acquire_sidebar_lock( 'portable_sync' ) ) {
		return;
	}
	if (
		1 <= (int) get_option( 'generate_xoso_sidebar_schema_version' )
			&& generate_xoso_sidebars_ready()
			&& ! $restore_empty
	) {
		generate_xoso_release_sidebar_lock( 'portable_sync' );
		return;
	}

	try {
		$config = array(
			'left' => array( 'name' => 'Sidebar Xổ Số Trái', 'sidebar' => 'sidebar-2' ),
			'right' => array( 'name' => 'Sidebar Xổ Số Phải', 'sidebar' => 'sidebar-1' ),
		);
		$trees = generate_xoso_sidebar_menu_trees();
		foreach ( $config as $key => $settings ) {
			$menu = wp_get_nav_menu_object( $settings['name'] );
			$menu_id = $menu
				? (int) $menu->term_id
				: xp_create_menu( $settings['name'], 'widget:' . $settings['sidebar'] );
			if ( is_wp_error( $menu_id ) || ! $menu_id ) {
				continue;
			}
			if ( ! $menu || 0 === (int) $menu->count ) {
				generate_xoso_add_sidebar_menu_nodes( $menu_id, $trees[ $key ] );
			}
			if ( generate_xoso_sidebar_is_blank( $settings['sidebar'] ) ) {
				generate_xoso_assign_sidebar_menu_widget( $settings['sidebar'], $menu_id );
			}
			generate_xoso_dedupe_sidebar_menu_items( $menu_id );
			generate_xoso_dedupe_sidebar_menu_widgets( $settings['sidebar'], $menu_id );
		}
		update_option( 'generate_xoso_sidebar_schema_version', '1', false );
	} finally {
		generate_xoso_release_sidebar_lock( 'portable_sync' );
	}
}
add_action( 'admin_init', 'generate_xoso_sync_wordpress_sidebars', 30 );

function generate_xoso_remove_footer_bar_menu_widgets() {
	if ( '2' === get_option( 'generate_xoso_footer_widget_schema' ) ) {
		return;
	}

	$sidebars = (array) wp_get_sidebars_widgets();
	$assigned = (array) ( $sidebars['footer-bar'] ?? array() );
	$kept = array();
	foreach ( $assigned as $widget_id ) {
		if ( ! preg_match( '/^nav_menu-\d+$/', (string) $widget_id ) ) {
			$kept[] = $widget_id;
		}
	}
	if ( $kept !== $assigned ) {
		$sidebars['footer-bar'] = $kept;
		wp_set_sidebars_widgets( $sidebars );
	}
	update_option( 'generate_xoso_footer_widget_schema', '2', false );
}
add_action( 'admin_init', 'generate_xoso_remove_footer_bar_menu_widgets', 31 );
add_action( 'after_switch_theme', 'generate_xoso_remove_footer_bar_menu_widgets', 31 );

function generate_xoso_footer_columns() {
	$columns = xp_menu( 'foot' );
	if ( ! $columns ) {
		return;
	}
	echo '<div class="footer-widgets"><div class="footer-widgets-container grid-container"><div class="inside-footer-widgets">';
	foreach ( $columns as $column ) {
		echo '<nav class="xp-footer-group" aria-label="' . esc_attr( $column['label'] ) . '"><h3 class="xp-footer-heading">' . esc_html( $column['label'] ) . '</h3><ul class="xp-footer-links">';
		foreach ( $column['kids'] as $item ) {
			echo '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a></li>';
		}
		echo '</ul></nav>';
	}
	echo '</div></div></div>';
}
add_action( 'generate_footer', 'generate_xoso_footer_columns', 5 );
add_filter( 'generate_footer_widgets', '__return_zero' );

function generate_xoso_repair_portable_sidebars() {
	if ( function_exists( 'generate_xoso_is_rest_request' ) && generate_xoso_is_rest_request() ) {
		return;
	}
	if ( 1 <= (int) get_option( 'generate_xoso_sidebar_repair_version' ) ) {
		return;
	}
	if ( ! generate_xoso_acquire_sidebar_lock( 'portable_sync' ) ) {
		return;
	}

	try {
		if ( 1 <= (int) get_option( 'generate_xoso_sidebar_repair_version' ) ) {
			return;
		}
		$config = array( 'Sidebar Xổ Số Trái' => 'sidebar-2', 'Sidebar Xổ Số Phải' => 'sidebar-1' );
		foreach ( $config as $menu_name => $sidebar_id ) {
			$menu = wp_get_nav_menu_object( $menu_name );
			if ( ! $menu || is_wp_error( $menu ) ) {
				continue;
			}
			generate_xoso_dedupe_sidebar_menu_items( (int) $menu->term_id );
			generate_xoso_dedupe_sidebar_menu_widgets( $sidebar_id, (int) $menu->term_id );
		}
		update_option( 'generate_xoso_sidebar_repair_version', '1', false );
	} finally {
		generate_xoso_release_sidebar_lock( 'portable_sync' );
	}
}
add_action( 'init', 'generate_xoso_repair_portable_sidebars', 45 );

function generate_xoso_sync_weekday_sidebar_menu() {
	if ( 2 <= (int) get_option( 'generate_xoso_sidebar_schema_version' ) ) {
		return;
	}
	if ( ! generate_xoso_acquire_sidebar_lock( 'portable_sync' ) ) {
		return;
	}

	try {
		if ( 2 <= (int) get_option( 'generate_xoso_sidebar_schema_version' ) ) {
			return;
		}
		$menu = wp_get_nav_menu_object( 'Sidebar Xổ Số Trái' );
		if ( $menu && ! is_wp_error( $menu ) ) {
			$exists = false;
			foreach ( (wp_get_nav_menu_items( $menu->term_id ) ?: array()) as $item ) {
				if ( 'Xổ số theo thứ' === $item->title ) {
					$exists = true;
					break;
				}
			}
			if ( ! $exists ) {
				generate_xoso_add_sidebar_menu_nodes( (int) $menu->term_id, array(
					generate_xoso_weekday_sidebar_menu_node()
				) );
			}
		}
		update_option( 'generate_xoso_sidebar_schema_version', '2', false );
	} finally {
		generate_xoso_release_sidebar_lock( 'portable_sync' );
	}
}
add_action( 'admin_init', 'generate_xoso_sync_weekday_sidebar_menu', 35 );

function generate_xoso_sync_current_sidebar_menus() {
	if ( function_exists( 'generate_xoso_is_rest_request' ) && generate_xoso_is_rest_request() ) {
		return;
	}
	$clock = function_exists( 'generate_xoso_live_clock' ) ? generate_xoso_live_clock() : null;
	$targets = function_exists( 'generate_xoso_schedule_target_dates' )
		? generate_xoso_schedule_target_dates( $clock )
		: array();
	$schedule_key = $targets
		? implode( '|', $targets )
		: ( $clock instanceof DateTimeImmutable ? $clock->format( 'Y-m-d' ) : wp_date( 'Y-m-d' ) );
	$version = (int) get_option( 'generate_xoso_sidebar_schema_version' );
	if ( 12 <= $version && $schedule_key === get_option( 'generate_xoso_sidebar_schedule_date' ) ) {
		return;
	}
	if ( ! generate_xoso_acquire_sidebar_lock( 'portable_sync' ) ) {
		return;
	}
	if (
		12 <= (int) get_option( 'generate_xoso_sidebar_schema_version' )
			&& $schedule_key === get_option( 'generate_xoso_sidebar_schedule_date' )
	) {
		generate_xoso_release_sidebar_lock( 'portable_sync' );
		return;
	}

	try {
		$menu = wp_get_nav_menu_object( 'Sidebar Xổ Số Phải' );
		if ( ! $menu || is_wp_error( $menu ) ) {
			return;
		}

		generate_xoso_dedupe_sidebar_menu_items( (int) $menu->term_id );
		$items = (wp_get_nav_menu_items( $menu->term_id ) ?: array());
		$remove_ids = array();
		$has_user_root = false;
		foreach ( $items as $item ) {
			if ( 0 !== (int) $item->menu_item_parent ) {
				continue;
			}
			$title = trim( wp_strip_all_tags( (string) $item->title ) );
			$managed = (string) get_post_meta( $item->ID, '_generate_xoso_sidebar_managed', true );
			if (
				'Dự đoán & Quay thử' === $title
					|| in_array( $managed, array( 'daily', 'daily_prediction', 'daily_tools_tabs' ), true )
			) {
				$remove_ids[] = (int) $item->ID;
			} elseif ( 'Công cụ xổ số' === $title ) {
				$has_user_root = true;
			}
		}
		for ( $index = 0; $index < count( $remove_ids ); ++$index ) {
			$parent_id = $remove_ids[ $index ];
			foreach ( $items as $item ) {
				if ( (int) $item->menu_item_parent === $parent_id && ! in_array( (int) $item->ID, $remove_ids, true ) ) {
					$remove_ids[] = (int) $item->ID;
				}
			}
		}
		foreach ( array_reverse( $remove_ids ) as $item_id ) {
			wp_delete_post( $item_id, true );
		}
		if ( ! $has_user_root ) {
			generate_xoso_add_sidebar_menu_nodes( (int) $menu->term_id, array(
				generate_xoso_daily_tools_sidebar_node()
			) );
		}
		update_option( 'generate_xoso_sidebar_schema_version', '12', false );
		update_option( 'generate_xoso_sidebar_schedule_date', $schedule_key, false );
	} finally {
		generate_xoso_release_sidebar_lock( 'portable_sync' );
	}
}
add_action( 'init', 'generate_xoso_sync_current_sidebar_menus', 50 );
