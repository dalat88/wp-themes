<?php
defined('ABSPATH') || exit;
$skgd_q = trim(get_search_query(false));
$skgd_type = skgd_search_type();
get_header();
?>
<div class="skgd-shellbox skgd-lattice">
    <div class="skgd-flow">
        <?php echo skgd_page_top(
            array(array('Tìm kiếm')),
            $skgd_q !== '' ? 'Kết quả tìm kiếm: ' . $skgd_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skgd-searcher skgd-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skgd-s-page">Tìm kiếm</label>
            <input type="search" id="skgd-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skgd_q); ?>">
            <?php if ($skgd_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skgd_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skgd_icon('search'); ?></button>
        </form>
        <?php
        if ($skgd_q !== '') {
            echo skgd_search_body($skgd_q, $skgd_type);
        } else {
            echo '<section class="skgd-tray">' . skgd_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skgd-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
