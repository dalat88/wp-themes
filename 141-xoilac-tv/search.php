<?php
defined('ABSPATH') || exit;
$xlt_q = trim(get_search_query(false));
$xlt_type = xlt_search_type();
get_header();
?>
<div class="xlt-holder xlt-mosaic">
    <div class="xlt-flow">
        <?php echo xlt_page_top(
            array(array('Tìm kiếm')),
            $xlt_q !== '' ? 'Kết quả tìm kiếm: ' . $xlt_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="xlt-scout xlt-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="xlt-s-page">Tìm kiếm</label>
            <input type="search" id="xlt-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($xlt_q); ?>">
            <?php if ($xlt_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($xlt_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo xlt_icon('search'); ?></button>
        </form>
        <?php
        if ($xlt_q !== '') {
            echo xlt_search_body($xlt_q, $xlt_type);
        } else {
            echo '<section class="xlt-shelf">' . xlt_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="xlt-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
