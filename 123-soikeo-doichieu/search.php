<?php
defined('ABSPATH') || exit;
$skdc_q = trim(get_search_query(false));
$skdc_type = skdc_search_type();
get_header();
?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php echo skdc_page_top(
            array(array('Tìm kiếm')),
            $skdc_q !== '' ? 'Kết quả tìm kiếm: ' . $skdc_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skdc-scan skdc-sta-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skdc-s-page">Tìm kiếm</label>
            <input type="search" id="skdc-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skdc_q); ?>">
            <?php if ($skdc_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skdc_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skdc_icon('search'); ?></button>
        </form>
        <?php
        if ($skdc_q !== '') {
            echo skdc_search_body($skdc_q, $skdc_type);
        } else {
            echo '<section class="skdc-compartment">' . skdc_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skdc-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
