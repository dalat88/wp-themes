<?php
defined('ABSPATH') || exit;
$mcn_q = trim(get_search_query(false));
$mcn_type = mcn_search_type();
get_header();
?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top(
            array(array('Tìm kiếm')),
            $mcn_q !== '' ? 'Kết quả tìm kiếm: ' . $mcn_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="mcn-quest mcn-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="mcn-s-page">Tìm kiếm</label>
            <input type="search" id="mcn-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($mcn_q); ?>">
            <?php if ($mcn_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($mcn_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo mcn_icon('search'); ?></button>
        </form>
        <?php
        if ($mcn_q !== '') {
            echo mcn_search_body($mcn_q, $mcn_type);
        } else {
            echo '<section class="mcn-frame">' . mcn_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
