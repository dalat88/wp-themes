<?php
defined('ABSPATH') || exit;
$gosc_q = trim(get_search_query(false));
$gosc_type = gosc_search_type();
get_header();
?>
<div class="gosc-envelope gosc-mesh">
    <div class="gosc-flow">
        <?php echo gosc_page_top(
            array(array('Tìm kiếm')),
            $gosc_q !== '' ? 'Kết quả tìm kiếm: ' . $gosc_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="gosc-probe gosc-sta-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="gosc-s-page">Tìm kiếm</label>
            <input type="search" id="gosc-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($gosc_q); ?>">
            <?php if ($gosc_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($gosc_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo gosc_icon('search'); ?></button>
        </form>
        <?php
        if ($gosc_q !== '') {
            echo gosc_search_body($gosc_q, $gosc_type);
        } else {
            echo '<section class="gosc-unit">' . gosc_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="gosc-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
