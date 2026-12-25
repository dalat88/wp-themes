<?php
defined('ABSPATH') || exit;
$knl_q = trim(get_search_query(false));
$knl_type = knl_search_type();
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(
            array(array('Tìm kiếm')),
            $knl_q !== '' ? 'Kết quả tìm kiếm: ' . $knl_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knl-searcher knl-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knl-s-page">Tìm kiếm</label>
            <input type="search" id="knl-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knl_q); ?>">
            <?php if ($knl_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knl_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knl_icon('search'); ?></button>
        </form>
        <?php
        if ($knl_q !== '') {
            echo knl_search_body($knl_q, $knl_type);
        } else {
            echo '<section class="knl-unit">' . knl_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
