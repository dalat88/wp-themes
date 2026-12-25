<?php
defined('ABSPATH') || exit;
$knlv_q = trim(get_search_query(false));
$knlv_type = knlv_search_type();
get_header();
?>
<div class="knlv-container knlv-gridbox">
    <div class="knlv-flow">
        <?php echo knlv_page_top(
            array(array('Tìm kiếm')),
            $knlv_q !== '' ? 'Kết quả tìm kiếm: ' . $knlv_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knlv-trace knlv-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knlv-s-page">Tìm kiếm</label>
            <input type="search" id="knlv-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knlv_q); ?>">
            <?php if ($knlv_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knlv_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knlv_icon('search'); ?></button>
        </form>
        <?php
        if ($knlv_q !== '') {
            echo knlv_search_body($knlv_q, $knlv_type);
        } else {
            echo '<section class="knlv-shelf">' . knlv_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knlv-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
