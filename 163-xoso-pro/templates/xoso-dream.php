<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$entries       = generate_xoso_dream_entries();
$categories    = generate_xoso_dream_categories();
$number_counts = array_fill( 0, 100, 0 );
$initial_limit = 12;
$found_posts   = isset( $GLOBALS['wp_query']->found_posts ) ? (int) $GLOBALS['wp_query']->found_posts : 0;
$root          = get_term_by( 'slug', 'so-mo', 'category' );
$root_id       = $root instanceof WP_Term ? (int) $root->term_id : 0;
$client_rows   = array();

foreach ( $entries as $entry ) {
	foreach ( $entry[4] as $number ) {
		$index = (int) $number;
		if ( isset( $number_counts[ $index ] ) ) {
			$number_counts[ $index ]++;
		}
	}
	$client_rows[] = array( $entry[0], $entry[1], $entry[2], $entry[4], $entry[5] );
}

$popular = array(
	'Chó'  => array( '29', '59', '95' ),
	'Mèo'  => array( '18', '58', '89' ),
	'Rắn'  => array( '32', '42', '72' ),
	'Cá'   => array( '76', '78', '79' ),
	'Chim' => array( '56', '67', '80' ),
	'Gà'   => array( '27', '28', '57' ),
	'Vịt'  => array( '49', '69', '79' ),
	'Lợn'  => array( '06', '66', '76' ),
);

get_header();
?>
<div id="primary" class="content-area">
	<main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?>
		<article class="xp-route-page inside-article">
			<section class="xp-dream" data-xoso-dream data-url-category="<?php echo esc_attr( get_query_var( 'xu_dream' ) ); ?>" data-url-number="<?php echo esc_attr( get_query_var( 'xu_number' ) ); ?>" data-url-query="<?php echo esc_attr( sanitize_text_field( generate_xoso_scalar_input( $_POST['q'] ?? $_POST['chu-cai'] ?? '' ) ) ); ?>">
				<header class="xp-dream-hero">
					<div>
						<small>TRA CỨU DÂN GIAN 00–99</small>
						<h1>Sổ mơ giải mã giấc mơ</h1>
						<p>Tìm hình ảnh trong mơ, xem gợi ý ý nghĩa và các cặp số dân gian liên quan.</p>
					</div>
					<p class="xp-dream-hero-meta"><strong><?php echo esc_html( count( $entries ) ); ?></strong> mục · <strong><?php echo esc_html( count( $categories ) - 1 ); ?></strong> chủ đề</p>
				</header>

				<div id="xp-giai-ma-giac-mo" class="xp-dream-search">
					<label>
						<span class="screen-reader-text">Tìm giấc mơ hoặc con số</span>
						<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
						<input type="search" data-dream-search autocomplete="off" placeholder="Tìm rắn, nước, rụng răng hoặc số 32…">
					</label>
					<button type="button" data-dream-clear>Xóa</button>
				</div>

				<nav class="xp-dream-categories" aria-label="Lọc theo chủ đề">
					<?php foreach ( $categories as $key => $label ) : ?>
						<button type="button" data-dream-category="<?php echo esc_attr( $key ); ?>" aria-pressed="<?php echo 'all' === $key ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
					<?php endforeach; ?>
				</nav>

				<div id="xp-giac-mo-pho-bien" class="xp-dream-quick" aria-label="Giấc mơ thường được tìm">
					<strong>Tra nhanh</strong>
					<?php foreach ( $popular as $title => $numbers ) : ?>
						<button type="button" data-dream-pick="<?php echo esc_attr( $title ); ?>"><?php echo esc_html( $title ); ?><small><?php echo esc_html( implode( '·', $numbers ) ); ?></small></button>
					<?php endforeach; ?>
				</div>

				<details id="xp-tra-nguoc-con-so" class="xp-dream-number-index">
					<summary><strong>Tra ngược theo số 00–99</strong><span>Chọn một số để lọc kết quả</span></summary>
					<div>
						<?php foreach ( $number_counts as $number => $count ) :
							$padded = str_pad( (string) $number, 2, '0', STR_PAD_LEFT );
							?>
							<button type="button" data-dream-number="<?php echo esc_attr( $padded ); ?>" aria-pressed="false"<?php echo $count ? '' : ' disabled'; ?>><strong><?php echo esc_html( $padded ); ?></strong><small><?php echo esc_html( $count ); ?></small></button>
						<?php endforeach; ?>
					</div>
				</details>

				<section id="xp-so-mo-con-so" class="xp-dream-directory" aria-labelledby="xp-dream-directory-title">
					<header>
						<div><small>DANH MỤC SỔ MƠ</small><h2 id="xp-dream-directory-title">Giải mã hình ảnh trong mơ</h2></div>
						<strong data-dream-count aria-live="polite"><?php echo esc_html( count( $entries ) ); ?> kết quả</strong>
					</header>
					<div class="xp-dream-table" role="table">
						<div class="xp-dream-table-head" role="row"><span>Giấc mơ</span><span>Con số</span><span>Gợi ý diễn giải</span></div>
						<div data-dream-list>
							<?php foreach ( array_slice( $entries, 0, $initial_limit ) as $entry ) : ?>
								<article class="xp-dream-item" role="row">
									<div class="xp-dream-name" role="cell"><strong><?php echo esc_html( $entry[0] ); ?></strong><span><?php echo esc_html( $entry[3] ); ?></span><small><?php echo esc_html( $entry[1] ); ?></small></div>
									<div class="xp-dream-numbers" role="cell"><?php foreach ( $entry[4] as $number ) : ?><button type="button" data-dream-number="<?php echo esc_attr( $number ); ?>"><?php echo esc_html( $number ); ?></button><?php endforeach; ?></div>
									<p role="cell"><?php echo esc_html( $entry[5] ); ?></p>
								</article>
							<?php endforeach; ?>
						</div>
					</div>
					<p class="xp-dream-empty" data-dream-empty hidden>Không tìm thấy mục phù hợp. Hãy thử một từ khóa ngắn hơn.</p>
					<button class="xp-dream-more" type="button" data-dream-more>Xem thêm</button>
				</section>

				<script type="application/json" data-dream-data><?php echo wp_json_encode( array( 'categories' => $categories, 'entries' => $client_rows ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
				<noscript><p class="xp-dream-noscript">Hãy bật JavaScript để tìm kiếm và xem toàn bộ danh mục Sổ mơ.</p></noscript>

				<details class="xp-dream-about">
					<summary>Tìm hiểu cách tra cứu và lưu ý</summary>
					<div>
						<section><h2>Cách tra Sổ mơ</h2><p>Nhớ lại hình ảnh nổi bật, chọn chủ đề hoặc nhập từ khóa. Ý nghĩa nên được xem như gợi ý để đối chiếu với cảm xúc và bối cảnh riêng.</p></section>
						<section><h2>Nội dung tham khảo</h2><p>Các cặp số là liên tưởng văn hóa dân gian, không bảo đảm hoặc dự báo kết quả xổ số. Nếu giấc mơ gây mất ngủ hay lo âu kéo dài, bạn nên trao đổi với chuyên gia phù hợp.</p></section>
					</div>
				</details>
			</section>

			<section class="xp-dream-posts" aria-labelledby="xp-dream-posts-title">
				<header class="xp-dream-posts-header">
					<div><small>BÀI VIẾT DO ADMIN CẬP NHẬT</small><h2 id="xp-dream-posts-title">Bài viết Sổ mơ mới</h2></div>
					<strong><?php echo esc_html( number_format_i18n( $found_posts ) ); ?> bài</strong>
				</header>
				<?php if ( have_posts() ) : ?>
					<div class="xp-dream-post-grid">
						<?php while ( have_posts() ) : the_post();
							$post_label = 'Sổ mơ';
							foreach ( (array) get_the_category() as $post_term ) {
								if ( generate_xoso_is_dream_term( $post_term ) && (int) $post_term->term_id !== $root_id ) {
									$post_label = $post_term->name;
									break;
								}
							}
							$excerpt = get_the_excerpt();
							if ( ! $excerpt ) {
								$excerpt = wp_trim_words( wp_strip_all_tags( get_the_content() ), 28 );
							}
							?>
							<article <?php post_class( 'xp-dream-post-card' ); ?>>
								<a class="xp-dream-post-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
									<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); else : ?><span><?php echo esc_html( generate_xoso_dream_initial( get_the_title() ) ); ?></span><?php endif; ?>
								</a>
								<div class="xp-dream-post-card-body">
									<div class="xp-dream-post-card-meta"><span><?php echo esc_html( $post_label ); ?></span><small><?php echo esc_html( get_the_date() ); ?></small></div>
									<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<p><?php echo esc_html( wp_trim_words( $excerpt, 22 ) ); ?></p>
									<a class="xp-dream-post-card-link" href="<?php the_permalink(); ?>">Đọc bài viết <span aria-hidden="true">→</span></a>
								</div>
							</article>
						<?php endwhile; ?>
					</div>
					<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '← Mới hơn', 'next_text' => 'Cũ hơn →' ) ); ?>
				<?php else : ?>
					<div class="xp-dream-posts-empty"><strong>Chưa có bài viết mới.</strong><p>Admin đăng bài vào chuyên mục “Sổ mơ”, bài sẽ tự động xuất hiện tại đây.</p></div>
				<?php endif; ?>
			</section>
		</article>
	<?php Xoso_Master::date_navigation(); ?></main>
</div>
<?php generate_xoso_finish_api_layout(); get_footer();
