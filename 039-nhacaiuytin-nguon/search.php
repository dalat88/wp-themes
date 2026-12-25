<?php
defined('ABSPATH') || exit;
$utng_q = trim(get_search_query(false));
$utng_type = utng_search_type();
get_header();
?>
<div class="utng-outer utng-gridbox">
    <div class="utng-newsline">
        <?php echo utng_page_top(
            array(array('Tìm kiếm')),
            $utng_q !== '' ? 'Kết quả tìm kiếm: ' . $utng_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="utng-searcher utng-st-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="utng-s-page">Tìm kiếm</label>
            <input type="search" id="utng-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($utng_q); ?>">
            <?php if ($utng_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($utng_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo utng_icon('search'); ?></button>
        </form>
        <?php
        if ($utng_q !== '') {
            echo utng_search_body($utng_q, $utng_type);
        } else {
            echo '<section class="utng-tray">' . utng_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="utng-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
