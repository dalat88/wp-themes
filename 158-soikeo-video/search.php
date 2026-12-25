<?php
defined('ABSPATH') || exit;
$skvd_q = trim(get_search_query(false));
$skvd_type = skvd_search_type();
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(
            array(array('Tìm kiếm')),
            $skvd_q !== '' ? 'Kết quả tìm kiếm: ' . $skvd_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skvd-quest skvd-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skvd-s-page">Tìm kiếm</label>
            <input type="search" id="skvd-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skvd_q); ?>">
            <?php if ($skvd_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skvd_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skvd_icon('search'); ?></button>
        </form>
        <?php
        if ($skvd_q !== '') {
            echo skvd_search_body($skvd_q, $skvd_type);
        } else {
            echo '<section class="skvd-section">' . skvd_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
