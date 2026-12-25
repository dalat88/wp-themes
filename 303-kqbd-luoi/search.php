<?php
defined('ABSPATH') || exit;
$kzlu_q = trim(get_search_query(false));
$kzlu_type = kzlu_search_type();
get_header();
?>
<div class="kzlu-envelope kzlu-mosaic">
    <div class="kzlu-flow">
        <?php echo kzlu_page_top(
            array(array('Tìm kiếm')),
            $kzlu_q !== '' ? 'Kết quả tìm kiếm: ' . $kzlu_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kzlu-scout kzlu-with-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kzlu-s-page">Tìm kiếm</label>
            <input type="search" id="kzlu-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kzlu_q); ?>">
            <?php if ($kzlu_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kzlu_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kzlu_icon('search'); ?></button>
        </form>
        <?php
        if ($kzlu_q !== '') {
            echo kzlu_search_body($kzlu_q, $kzlu_type);
        } else {
            echo '<section class="kzlu-sheet">' . kzlu_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kzlu-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
