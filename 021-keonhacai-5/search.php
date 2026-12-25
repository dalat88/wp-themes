<?php
defined('ABSPATH') || exit;
$kna_q = trim(get_search_query(false));
$kna_type = kna_search_type();
get_header();
?>
<div class="kna-envelope kna-layout">
    <div class="kna-flow">
        <?php echo kna_page_top(
            array(array('Tìm kiếm')),
            $kna_q !== '' ? 'Kết quả tìm kiếm: ' . $kna_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kna-trace kna-when-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kna-s-page">Tìm kiếm</label>
            <input type="search" id="kna-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kna_q); ?>">
            <?php if ($kna_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kna_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kna_icon('search'); ?></button>
        </form>
        <?php
        if ($kna_q !== '') {
            echo kna_search_body($kna_q, $kna_type);
        } else {
            echo '<section class="kna-sheet">' . kna_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kna-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
