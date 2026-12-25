<?php
defined('ABSPATH') || exit;
$knli_q = trim(get_search_query(false));
$knli_type = knli_search_type();
get_header();
?>
<div class="knli-container knli-gridbox">
    <div class="knli-flow">
        <?php echo knli_page_top(
            array(array('Tìm kiếm')),
            $knli_q !== '' ? 'Kết quả tìm kiếm: ' . $knli_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knli-searcher knli-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knli-s-page">Tìm kiếm</label>
            <input type="search" id="knli-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knli_q); ?>">
            <?php if ($knli_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knli_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knli_icon('search'); ?></button>
        </form>
        <?php
        if ($knli_q !== '') {
            echo knli_search_body($knli_q, $knli_type);
        } else {
            echo '<section class="knli-frame">' . knli_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knli-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
