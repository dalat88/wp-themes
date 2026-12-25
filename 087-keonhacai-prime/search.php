<?php
defined('ABSPATH') || exit;
$knpr_q = trim(get_search_query(false));
$knpr_type = knpr_search_type();
get_header();
?>
<div class="knpr-shellbox knpr-lattice">
    <div class="knpr-newsline">
        <?php echo knpr_page_top(
            array(array('Tìm kiếm')),
            $knpr_q !== '' ? 'Kết quả tìm kiếm: ' . $knpr_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knpr-searcher knpr-st-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knpr-s-page">Tìm kiếm</label>
            <input type="search" id="knpr-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knpr_q); ?>">
            <?php if ($knpr_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knpr_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knpr_icon('search'); ?></button>
        </form>
        <?php
        if ($knpr_q !== '') {
            echo knpr_search_body($knpr_q, $knpr_type);
        } else {
            echo '<section class="knpr-slab">' . knpr_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knpr-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
