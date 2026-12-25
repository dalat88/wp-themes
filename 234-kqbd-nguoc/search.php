<?php
defined('ABSPATH') || exit;
$kzng_q = trim(get_search_query(false));
$kzng_type = kzng_search_type();
get_header();
?>
<div class="kzng-casing kzng-mesh">
    <div class="kzng-roll">
        <?php echo kzng_page_top(
            array(array('Tìm kiếm')),
            $kzng_q !== '' ? 'Kết quả tìm kiếm: ' . $kzng_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kzng-scan kzng-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kzng-s-page">Tìm kiếm</label>
            <input type="search" id="kzng-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kzng_q); ?>">
            <?php if ($kzng_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kzng_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kzng_icon('search'); ?></button>
        </form>
        <?php
        if ($kzng_q !== '') {
            echo kzng_search_body($kzng_q, $kzng_type);
        } else {
            echo '<section class="kzng-sheet">' . kzng_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kzng-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
