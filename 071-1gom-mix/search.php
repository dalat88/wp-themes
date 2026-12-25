<?php
defined('ABSPATH') || exit;
$gomx_q = trim(get_search_query(false));
$gomx_type = gomx_search_type();
get_header();
?>
<div class="gomx-casing gomx-gridbox">
    <div class="gomx-flow">
        <?php echo gomx_page_top(
            array(array('Tìm kiếm')),
            $gomx_q !== '' ? 'Kết quả tìm kiếm: ' . $gomx_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="gomx-searcher gomx-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="gomx-s-page">Tìm kiếm</label>
            <input type="search" id="gomx-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($gomx_q); ?>">
            <?php if ($gomx_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($gomx_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo gomx_icon('search'); ?></button>
        </form>
        <?php
        if ($gomx_q !== '') {
            echo gomx_search_body($gomx_q, $gomx_type);
        } else {
            echo '<section class="gomx-sheet">' . gomx_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="gomx-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
