<?php
defined('ABSPATH') || exit;
$goar_q = trim(get_search_query(false));
$goar_type = goar_search_type();
get_header();
?>
<div class="goar-holder goar-mesh">
    <div class="goar-roll">
        <?php echo goar_page_top(
            array(array('Tìm kiếm')),
            $goar_q !== '' ? 'Kết quả tìm kiếm: ' . $goar_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="goar-quest goar-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="goar-s-page">Tìm kiếm</label>
            <input type="search" id="goar-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($goar_q); ?>">
            <?php if ($goar_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($goar_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo goar_icon('search'); ?></button>
        </form>
        <?php
        if ($goar_q !== '') {
            echo goar_search_body($goar_q, $goar_type);
        } else {
            echo '<section class="goar-shelf">' . goar_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="goar-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
