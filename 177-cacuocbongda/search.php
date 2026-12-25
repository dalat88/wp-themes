<?php
defined('ABSPATH') || exit;
$ccb_q = trim(get_search_query(false));
$ccb_type = ccb_search_type();
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(
            array(array('Tìm kiếm')),
            $ccb_q !== '' ? 'Kết quả tìm kiếm: ' . $ccb_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="ccb-searcher ccb-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="ccb-s-page">Tìm kiếm</label>
            <input type="search" id="ccb-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($ccb_q); ?>">
            <?php if ($ccb_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($ccb_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo ccb_icon('search'); ?></button>
        </form>
        <?php
        if ($ccb_q !== '') {
            echo ccb_search_body($ccb_q, $ccb_type);
        } else {
            echo '<section class="ccb-pane">' . ccb_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
