<?php
defined('ABSPATH') || exit;
$utdc_q = trim(get_search_query(false));
$utdc_type = utdc_search_type();
get_header();
?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top(
            array(array('Tìm kiếm')),
            $utdc_q !== '' ? 'Kết quả tìm kiếm: ' . $utdc_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="utdc-probe utdc-with-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="utdc-s-page">Tìm kiếm</label>
            <input type="search" id="utdc-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($utdc_q); ?>">
            <?php if ($utdc_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($utdc_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo utdc_icon('search'); ?></button>
        </form>
        <?php
        if ($utdc_q !== '') {
            echo utdc_search_body($utdc_q, $utdc_type);
        } else {
            echo '<section class="utdc-module">' . utdc_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
