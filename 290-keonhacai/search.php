<?php
defined('ABSPATH') || exit;
$knc_q = trim(get_search_query(false));
$knc_type = knc_search_type();
get_header();
?>
<div class="knc-shellbox knc-mesh">
    <div class="knc-flow">
        <?php echo knc_page_top(
            array(array('Tìm kiếm')),
            $knc_q !== '' ? 'Kết quả tìm kiếm: ' . $knc_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knc-searcher knc-may-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knc-s-page">Tìm kiếm</label>
            <input type="search" id="knc-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knc_q); ?>">
            <?php if ($knc_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knc_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knc_icon('search'); ?></button>
        </form>
        <?php
        if ($knc_q !== '') {
            echo knc_search_body($knc_q, $knc_type);
        } else {
            echo '<section class="knc-compartment">' . knc_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knc-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
