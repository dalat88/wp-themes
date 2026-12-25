<?php
defined('ABSPATH') || exit;
$bzvo_q = trim(get_search_query(false));
$bzvo_type = bzvo_search_type();
get_header();
?>
<div class="bzvo-envelope bzvo-lattice">
    <div class="bzvo-roll">
        <?php echo bzvo_page_top(
            array(array('Tìm kiếm')),
            $bzvo_q !== '' ? 'Kết quả tìm kiếm: ' . $bzvo_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bzvo-quest bzvo-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bzvo-s-page">Tìm kiếm</label>
            <input type="search" id="bzvo-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bzvo_q); ?>">
            <?php if ($bzvo_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bzvo_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bzvo_icon('search'); ?></button>
        </form>
        <?php
        if ($bzvo_q !== '') {
            echo bzvo_search_body($bzvo_q, $bzvo_type);
        } else {
            echo '<section class="bzvo-sheet">' . bzvo_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bzvo-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
