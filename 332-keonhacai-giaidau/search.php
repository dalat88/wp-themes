<?php
defined('ABSPATH') || exit;
$kngd_q = trim(get_search_query(false));
$kngd_type = kngd_search_type();
get_header();
?>
<div class="kngd-outer kngd-gridbox">
    <div class="kngd-listfeed">
        <?php echo kngd_page_top(
            array(array('Tìm kiếm')),
            $kngd_q !== '' ? 'Kết quả tìm kiếm: ' . $kngd_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kngd-scout kngd-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kngd-s-page">Tìm kiếm</label>
            <input type="search" id="kngd-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kngd_q); ?>">
            <?php if ($kngd_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kngd_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kngd_icon('search'); ?></button>
        </form>
        <?php
        if ($kngd_q !== '') {
            echo kngd_search_body($kngd_q, $kngd_type);
        } else {
            echo '<section class="kngd-unit">' . kngd_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kngd-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
