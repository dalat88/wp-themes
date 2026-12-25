<?php
defined('ABSPATH') || exit;
$bzar_q = trim(get_search_query(false));
$bzar_type = bzar_search_type();
get_header();
?>
<div class="bzar-envelope bzar-mesh">
    <div class="bzar-flow">
        <?php echo bzar_page_top(
            array(array('Tìm kiếm')),
            $bzar_q !== '' ? 'Kết quả tìm kiếm: ' . $bzar_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bzar-trace bzar-st-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bzar-s-page">Tìm kiếm</label>
            <input type="search" id="bzar-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bzar_q); ?>">
            <?php if ($bzar_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bzar_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bzar_icon('search'); ?></button>
        </form>
        <?php
        if ($bzar_q !== '') {
            echo bzar_search_body($bzar_q, $bzar_type);
        } else {
            echo '<section class="bzar-pane">' . bzar_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bzar-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
