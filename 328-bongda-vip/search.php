<?php
defined('ABSPATH') || exit;
$bzvi_q = trim(get_search_query(false));
$bzvi_type = bzvi_search_type();
get_header();
?>
<div class="bzvi-outer bzvi-lattice">
    <div class="bzvi-roll">
        <?php echo bzvi_page_top(
            array(array('Tìm kiếm')),
            $bzvi_q !== '' ? 'Kết quả tìm kiếm: ' . $bzvi_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bzvi-searcher bzvi-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bzvi-s-page">Tìm kiếm</label>
            <input type="search" id="bzvi-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bzvi_q); ?>">
            <?php if ($bzvi_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bzvi_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bzvi_icon('search'); ?></button>
        </form>
        <?php
        if ($bzvi_q !== '') {
            echo bzvi_search_body($bzvi_q, $bzvi_type);
        } else {
            echo '<section class="bzvi-tray">' . bzvi_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bzvi-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
