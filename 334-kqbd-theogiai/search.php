<?php
defined('ABSPATH') || exit;
$kztg_q = trim(get_search_query(false));
$kztg_type = kztg_search_type();
get_header();
?>
<div class="kztg-shellbox kztg-mesh">
    <div class="kztg-flow">
        <?php echo kztg_page_top(
            array(array('Tìm kiếm')),
            $kztg_q !== '' ? 'Kết quả tìm kiếm: ' . $kztg_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kztg-searcher kztg-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kztg-s-page">Tìm kiếm</label>
            <input type="search" id="kztg-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kztg_q); ?>">
            <?php if ($kztg_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kztg_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kztg_icon('search'); ?></button>
        </form>
        <?php
        if ($kztg_q !== '') {
            echo kztg_search_body($kztg_q, $kztg_type);
        } else {
            echo '<section class="kztg-pane">' . kztg_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kztg-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
