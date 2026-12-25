<?php
defined('ABSPATH') || exit;
$knp_q = trim(get_search_query(false));
$knp_type = knp_search_type();
get_header();
?>
<div class="knp-holder knp-lattice">
    <div class="knp-newsline">
        <?php echo knp_page_top(
            array(array('Tìm kiếm')),
            $knp_q !== '' ? 'Kết quả tìm kiếm: ' . $knp_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knp-searcher knp-has-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knp-s-page">Tìm kiếm</label>
            <input type="search" id="knp-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knp_q); ?>">
            <?php if ($knp_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knp_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knp_icon('search'); ?></button>
        </form>
        <?php
        if ($knp_q !== '') {
            echo knp_search_body($knp_q, $knp_type);
        } else {
            echo '<section class="knp-section">' . knp_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knp-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
