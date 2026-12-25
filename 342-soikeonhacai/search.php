<?php
defined('ABSPATH') || exit;
$skn_q = trim(get_search_query(false));
$skn_type = skn_search_type();
get_header();
?>
<div class="skn-envelope skn-matrix">
    <div class="skn-newsline">
        <?php echo skn_page_top(
            array(array('Tìm kiếm')),
            $skn_q !== '' ? 'Kết quả tìm kiếm: ' . $skn_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skn-probe skn-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skn-s-page">Tìm kiếm</label>
            <input type="search" id="skn-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skn_q); ?>">
            <?php if ($skn_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skn_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skn_icon('search'); ?></button>
        </form>
        <?php
        if ($skn_q !== '') {
            echo skn_search_body($skn_q, $skn_type);
        } else {
            echo '<section class="skn-module">' . skn_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skn-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
