<?php
defined('ABSPATH') || exit;
$gotv_q = trim(get_search_query(false));
$gotv_type = gotv_search_type();
get_header();
?>
<div class="gotv-container gotv-mosaic">
    <div class="gotv-listfeed">
        <?php echo gotv_page_top(
            array(array('Tìm kiếm')),
            $gotv_q !== '' ? 'Kết quả tìm kiếm: ' . $gotv_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="gotv-trace gotv-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="gotv-s-page">Tìm kiếm</label>
            <input type="search" id="gotv-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($gotv_q); ?>">
            <?php if ($gotv_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($gotv_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo gotv_icon('search'); ?></button>
        </form>
        <?php
        if ($gotv_q !== '') {
            echo gotv_search_body($gotv_q, $gotv_type);
        } else {
            echo '<section class="gotv-bay">' . gotv_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="gotv-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
