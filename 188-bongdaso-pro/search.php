<?php
defined('ABSPATH') || exit;
$bdp_q = trim(get_search_query(false));
$bdp_type = bdp_search_type();
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top(
            array(array('Tìm kiếm')),
            $bdp_q !== '' ? 'Kết quả tìm kiếm: ' . $bdp_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdp-scout bdp-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdp-s-page">Tìm kiếm</label>
            <input type="search" id="bdp-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdp_q); ?>">
            <?php if ($bdp_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdp_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdp_icon('search'); ?></button>
        </form>
        <?php
        if ($bdp_q !== '') {
            echo bdp_search_body($bdp_q, $bdp_type);
        } else {
            echo '<section class="bdp-compartment">' . bdp_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
