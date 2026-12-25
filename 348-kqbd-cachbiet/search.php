<?php
defined('ABSPATH') || exit;
$kzca_q = trim(get_search_query(false));
$kzca_type = kzca_search_type();
get_header();
?>
<div class="kzca-outer kzca-lattice">
    <div class="kzca-channel">
        <?php echo kzca_page_top(
            array(array('Tìm kiếm')),
            $kzca_q !== '' ? 'Kết quả tìm kiếm: ' . $kzca_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kzca-trace kzca-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kzca-s-page">Tìm kiếm</label>
            <input type="search" id="kzca-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kzca_q); ?>">
            <?php if ($kzca_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kzca_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kzca_icon('search'); ?></button>
        </form>
        <?php
        if ($kzca_q !== '') {
            echo kzca_search_body($kzca_q, $kzca_type);
        } else {
            echo '<section class="kzca-section">' . kzca_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kzca-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
