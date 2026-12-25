<?php
defined('ABSPATH') || exit;
$skts_q = trim(get_search_query(false));
$skts_type = skts_search_type();
get_header();
?>
<div class="skts-casing skts-matrix">
    <div class="skts-roll">
        <?php echo skts_page_top(
            array(array('Tìm kiếm')),
            $skts_q !== '' ? 'Kết quả tìm kiếm: ' . $skts_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skts-trace skts-can-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skts-s-page">Tìm kiếm</label>
            <input type="search" id="skts-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skts_q); ?>">
            <?php if ($skts_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skts_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skts_icon('search'); ?></button>
        </form>
        <?php
        if ($skts_q !== '') {
            echo skts_search_body($skts_q, $skts_type);
        } else {
            echo '<section class="skts-slab">' . skts_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skts-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
