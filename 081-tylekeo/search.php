<?php
defined('ABSPATH') || exit;
$tlk_q = trim(get_search_query(false));
$tlk_type = tlk_search_type();
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top(
            array(array('Tìm kiếm')),
            $tlk_q !== '' ? 'Kết quả tìm kiếm: ' . $tlk_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="tlk-probe tlk-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="tlk-s-page">Tìm kiếm</label>
            <input type="search" id="tlk-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($tlk_q); ?>">
            <?php if ($tlk_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($tlk_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo tlk_icon('search'); ?></button>
        </form>
        <?php
        if ($tlk_q !== '') {
            echo tlk_search_body($tlk_q, $tlk_type);
        } else {
            echo '<section class="tlk-tray">' . tlk_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
