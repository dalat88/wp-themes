<?php
defined('ABSPATH') || exit;
$bdbh_q = trim(get_search_query(false));
$bdbh_type = bdbh_search_type();
get_header();
?>
<div class="bdbh-outer bdbh-mosaic">
    <div class="bdbh-listfeed">
        <?php echo bdbh_page_top(
            array(array('Tìm kiếm')),
            $bdbh_q !== '' ? 'Kết quả tìm kiếm: ' . $bdbh_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdbh-scan bdbh-can-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdbh-s-page">Tìm kiếm</label>
            <input type="search" id="bdbh-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdbh_q); ?>">
            <?php if ($bdbh_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdbh_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdbh_icon('search'); ?></button>
        </form>
        <?php
        if ($bdbh_q !== '') {
            echo bdbh_search_body($bdbh_q, $bdbh_type);
        } else {
            echo '<section class="bdbh-section">' . bdbh_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdbh-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
