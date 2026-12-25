<?php
defined('ABSPATH') || exit;
$ps_q = trim(get_search_query(false));
$ps_type = ps_search_type();
get_header();
?>
<div class="ps-holder ps-mosaic">
    <div class="ps-channel">
        <?php echo ps_page_top(
            array(array('Tìm kiếm')),
            $ps_q !== '' ? 'Kết quả tìm kiếm: ' . $ps_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="ps-scan ps-may-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="ps-s-page">Tìm kiếm</label>
            <input type="search" id="ps-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($ps_q); ?>">
            <?php if ($ps_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($ps_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo ps_icon('search'); ?></button>
        </form>
        <?php
        if ($ps_q !== '') {
            echo ps_search_body($ps_q, $ps_type);
        } else {
            echo '<section class="ps-slab">' . ps_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="ps-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
