<?php
defined('ABSPATH') || exit;
$skli_q = trim(get_search_query(false));
$skli_type = skli_search_type();
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top(
            array(array('Tìm kiếm')),
            $skli_q !== '' ? 'Kết quả tìm kiếm: ' . $skli_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skli-scout skli-has-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skli-s-page">Tìm kiếm</label>
            <input type="search" id="skli-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skli_q); ?>">
            <?php if ($skli_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skli_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skli_icon('search'); ?></button>
        </form>
        <?php
        if ($skli_q !== '') {
            echo skli_search_body($skli_q, $skli_type);
        } else {
            echo '<section class="skli-tray">' . skli_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
