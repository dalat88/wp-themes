<?php
defined('ABSPATH') || exit;
$bdtv_q = trim(get_search_query(false));
$bdtv_type = bdtv_search_type();
get_header();
?>
<div class="bdtv-container bdtv-mesh">
    <div class="bdtv-listfeed">
        <?php echo bdtv_page_top(
            array(array('Tìm kiếm')),
            $bdtv_q !== '' ? 'Kết quả tìm kiếm: ' . $bdtv_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdtv-searcher bdtv-st-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdtv-s-page">Tìm kiếm</label>
            <input type="search" id="bdtv-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdtv_q); ?>">
            <?php if ($bdtv_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdtv_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdtv_icon('search'); ?></button>
        </form>
        <?php
        if ($bdtv_q !== '') {
            echo bdtv_search_body($bdtv_q, $bdtv_type);
        } else {
            echo '<section class="bdtv-frame">' . bdtv_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdtv-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
