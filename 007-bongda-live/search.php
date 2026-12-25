<?php
defined('ABSPATH') || exit;
$bdlv_q = trim(get_search_query(false));
$bdlv_type = bdlv_search_type();
get_header();
?>
<div class="bdlv-holder bdlv-matrix">
    <div class="bdlv-flow">
        <?php echo bdlv_page_top(
            array(array('Tìm kiếm')),
            $bdlv_q !== '' ? 'Kết quả tìm kiếm: ' . $bdlv_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdlv-trace bdlv-may-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdlv-s-page">Tìm kiếm</label>
            <input type="search" id="bdlv-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdlv_q); ?>">
            <?php if ($bdlv_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdlv_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdlv_icon('search'); ?></button>
        </form>
        <?php
        if ($bdlv_q !== '') {
            echo bdlv_search_body($bdlv_q, $bdlv_type);
        } else {
            echo '<section class="bdlv-tray">' . bdlv_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdlv-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
