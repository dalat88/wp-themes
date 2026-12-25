<?php
defined('ABSPATH') || exit;
$xlc_q = trim(get_search_query(false));
$xlc_type = xlc_search_type();
get_header();
?>
<div class="xlc-casing xlc-gridbox">
    <div class="xlc-channel">
        <?php echo xlc_page_top(
            array(array('Tìm kiếm')),
            $xlc_q !== '' ? 'Kết quả tìm kiếm: ' . $xlc_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="xlc-scout xlc-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="xlc-s-page">Tìm kiếm</label>
            <input type="search" id="xlc-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($xlc_q); ?>">
            <?php if ($xlc_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($xlc_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo xlc_icon('search'); ?></button>
        </form>
        <?php
        if ($xlc_q !== '') {
            echo xlc_search_body($xlc_q, $xlc_type);
        } else {
            echo '<section class="xlc-compartment">' . xlc_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="xlc-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
