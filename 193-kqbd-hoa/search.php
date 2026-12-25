<?php
defined('ABSPATH') || exit;
$kzho_q = trim(get_search_query(false));
$kzho_type = kzho_search_type();
get_header();
?>
<div class="kzho-container kzho-mosaic">
    <div class="kzho-listfeed">
        <?php echo kzho_page_top(
            array(array('Tìm kiếm')),
            $kzho_q !== '' ? 'Kết quả tìm kiếm: ' . $kzho_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kzho-searcher kzho-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kzho-s-page">Tìm kiếm</label>
            <input type="search" id="kzho-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kzho_q); ?>">
            <?php if ($kzho_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kzho_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kzho_icon('search'); ?></button>
        </form>
        <?php
        if ($kzho_q !== '') {
            echo kzho_search_body($kzho_q, $kzho_type);
        } else {
            echo '<section class="kzho-pane">' . kzho_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kzho-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
