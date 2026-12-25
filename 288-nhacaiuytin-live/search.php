<?php
defined('ABSPATH') || exit;
$utlv_q = trim(get_search_query(false));
$utlv_type = utlv_search_type();
get_header();
?>
<div class="utlv-container utlv-mosaic">
    <div class="utlv-flow">
        <?php echo utlv_page_top(
            array(array('Tìm kiếm')),
            $utlv_q !== '' ? 'Kết quả tìm kiếm: ' . $utlv_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="utlv-probe utlv-st-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="utlv-s-page">Tìm kiếm</label>
            <input type="search" id="utlv-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($utlv_q); ?>">
            <?php if ($utlv_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($utlv_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo utlv_icon('search'); ?></button>
        </form>
        <?php
        if ($utlv_q !== '') {
            echo utlv_search_body($utlv_q, $utlv_type);
        } else {
            echo '<section class="utlv-unit">' . utlv_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="utlv-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
