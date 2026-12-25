<?php
defined('ABSPATH') || exit;
$knbd_q = trim(get_search_query(false));
$knbd_type = knbd_search_type();
get_header();
?>
<div class="knbd-envelope knbd-mesh">
    <div class="knbd-roll">
        <?php echo knbd_page_top(
            array(array('Tìm kiếm')),
            $knbd_q !== '' ? 'Kết quả tìm kiếm: ' . $knbd_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knbd-searcher knbd-has-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knbd-s-page">Tìm kiếm</label>
            <input type="search" id="knbd-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knbd_q); ?>">
            <?php if ($knbd_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knbd_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knbd_icon('search'); ?></button>
        </form>
        <?php
        if ($knbd_q !== '') {
            echo knbd_search_body($knbd_q, $knbd_type);
        } else {
            echo '<section class="knbd-module">' . knbd_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knbd-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
