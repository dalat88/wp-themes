<?php
defined('ABSPATH') || exit;
$skra_q = trim(get_search_query(false));
$skra_type = skra_search_type();
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top(
            array(array('Tìm kiếm')),
            $skra_q !== '' ? 'Kết quả tìm kiếm: ' . $skra_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skra-scan skra-has-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skra-s-page">Tìm kiếm</label>
            <input type="search" id="skra-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skra_q); ?>">
            <?php if ($skra_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skra_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skra_icon('search'); ?></button>
        </form>
        <?php
        if ($skra_q !== '') {
            echo skra_search_body($skra_q, $skra_type);
        } else {
            echo '<section class="skra-tray">' . skra_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
