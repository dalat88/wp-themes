<?php
defined('ABSPATH') || exit;
$ncu_q = trim(get_search_query(false));
$ncu_type = ncu_search_type();
get_header();
?>
<div class="ncu-shellbox ncu-mosaic">
    <div class="ncu-flow">
        <?php echo ncu_page_top(
            array(array('Tìm kiếm')),
            $ncu_q !== '' ? 'Kết quả tìm kiếm: ' . $ncu_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="ncu-searcher ncu-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="ncu-s-page">Tìm kiếm</label>
            <input type="search" id="ncu-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($ncu_q); ?>">
            <?php if ($ncu_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($ncu_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo ncu_icon('search'); ?></button>
        </form>
        <?php
        if ($ncu_q !== '') {
            echo ncu_search_body($ncu_q, $ncu_type);
        } else {
            echo '<section class="ncu-block">' . ncu_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="ncu-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
