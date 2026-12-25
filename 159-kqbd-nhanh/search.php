<?php
defined('ABSPATH') || exit;
$kzna_q = trim(get_search_query(false));
$kzna_type = kzna_search_type();
get_header();
?>
<div class="kzna-container kzna-lattice">
    <div class="kzna-flow">
        <?php echo kzna_page_top(
            array(array('Tìm kiếm')),
            $kzna_q !== '' ? 'Kết quả tìm kiếm: ' . $kzna_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kzna-quest kzna-st-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kzna-s-page">Tìm kiếm</label>
            <input type="search" id="kzna-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kzna_q); ?>">
            <?php if ($kzna_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kzna_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kzna_icon('search'); ?></button>
        </form>
        <?php
        if ($kzna_q !== '') {
            echo kzna_search_body($kzna_q, $kzna_type);
        } else {
            echo '<section class="kzna-shelf">' . kzna_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kzna-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
