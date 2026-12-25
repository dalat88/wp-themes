<?php
defined('ABSPATH') || exit;
$bzde_q = trim(get_search_query(false));
$bzde_type = bzde_search_type();
get_header();
?>
<div class="bzde-envelope bzde-lattice">
    <div class="bzde-listfeed">
        <?php echo bzde_page_top(
            array(array('Tìm kiếm')),
            $bzde_q !== '' ? 'Kết quả tìm kiếm: ' . $bzde_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bzde-quest bzde-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bzde-s-page">Tìm kiếm</label>
            <input type="search" id="bzde-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bzde_q); ?>">
            <?php if ($bzde_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bzde_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bzde_icon('search'); ?></button>
        </form>
        <?php
        if ($bzde_q !== '') {
            echo bzde_search_body($bzde_q, $bzde_type);
        } else {
            echo '<section class="bzde-compartment">' . bzde_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bzde-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
