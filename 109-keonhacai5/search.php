<?php
defined('ABSPATH') || exit;
$knm_q = trim(get_search_query(false));
$knm_type = knm_search_type();
get_header();
?>
<div class="knm-holder knm-mosaic">
    <div class="knm-roll">
        <?php echo knm_page_top(
            array(array('Tìm kiếm')),
            $knm_q !== '' ? 'Kết quả tìm kiếm: ' . $knm_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knm-scan knm-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knm-s-page">Tìm kiếm</label>
            <input type="search" id="knm-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knm_q); ?>">
            <?php if ($knm_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knm_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knm_icon('search'); ?></button>
        </form>
        <?php
        if ($knm_q !== '') {
            echo knm_search_body($knm_q, $knm_type);
        } else {
            echo '<section class="knm-section">' . knm_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knm-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
