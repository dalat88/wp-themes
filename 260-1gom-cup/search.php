<?php
defined('ABSPATH') || exit;
$gocu_q = trim(get_search_query(false));
$gocu_type = gocu_search_type();
get_header();
?>
<div class="gocu-envelope gocu-lattice">
    <div class="gocu-roll">
        <?php echo gocu_page_top(
            array(array('Tìm kiếm')),
            $gocu_q !== '' ? 'Kết quả tìm kiếm: ' . $gocu_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="gocu-searcher gocu-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="gocu-s-page">Tìm kiếm</label>
            <input type="search" id="gocu-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($gocu_q); ?>">
            <?php if ($gocu_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($gocu_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo gocu_icon('search'); ?></button>
        </form>
        <?php
        if ($gocu_q !== '') {
            echo gocu_search_body($gocu_q, $gocu_type);
        } else {
            echo '<section class="gocu-block">' . gocu_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="gocu-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
