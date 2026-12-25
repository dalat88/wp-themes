<?php
defined('ABSPATH') || exit;
$knah_q = trim(get_search_query(false));
$knah_type = knah_search_type();
get_header();
?>
<div class="knah-holder knah-matrix">
    <div class="knah-flow">
        <?php echo knah_page_top(
            array(array('Tìm kiếm')),
            $knah_q !== '' ? 'Kết quả tìm kiếm: ' . $knah_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knah-trace knah-st-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knah-s-page">Tìm kiếm</label>
            <input type="search" id="knah-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knah_q); ?>">
            <?php if ($knah_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knah_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knah_icon('search'); ?></button>
        </form>
        <?php
        if ($knah_q !== '') {
            echo knah_search_body($knah_q, $knah_type);
        } else {
            echo '<section class="knah-shelf">' . knah_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knah-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
