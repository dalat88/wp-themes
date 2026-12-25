<?php
defined('ABSPATH') || exit;
$kbh_q = trim(get_search_query(false));
$kbh_type = kbh_search_type();
get_header();
?>
<div class="kbh-envelope kbh-matrix">
    <div class="kbh-listfeed">
        <?php echo kbh_page_top(
            array(array('Tìm kiếm')),
            $kbh_q !== '' ? 'Kết quả tìm kiếm: ' . $kbh_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kbh-probe kbh-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kbh-s-page">Tìm kiếm</label>
            <input type="search" id="kbh-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kbh_q); ?>">
            <?php if ($kbh_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kbh_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kbh_icon('search'); ?></button>
        </form>
        <?php
        if ($kbh_q !== '') {
            echo kbh_search_body($kbh_q, $kbh_type);
        } else {
            echo '<section class="kbh-module">' . kbh_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kbh-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
