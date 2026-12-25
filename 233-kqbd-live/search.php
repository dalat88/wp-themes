<?php
defined('ABSPATH') || exit;
$kql_q = trim(get_search_query(false));
$kql_type = kql_search_type();
get_header();
?>
<div class="kql-envelope kql-lattice">
    <div class="kql-channel">
        <?php echo kql_page_top(
            array(array('Tìm kiếm')),
            $kql_q !== '' ? 'Kết quả tìm kiếm: ' . $kql_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kql-scan kql-with-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kql-s-page">Tìm kiếm</label>
            <input type="search" id="kql-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kql_q); ?>">
            <?php if ($kql_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kql_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kql_icon('search'); ?></button>
        </form>
        <?php
        if ($kql_q !== '') {
            echo kql_search_body($kql_q, $kql_type);
        } else {
            echo '<section class="kql-slab">' . kql_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kql-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
