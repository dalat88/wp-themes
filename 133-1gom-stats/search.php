<?php
defined('ABSPATH') || exit;
$gost_q = trim(get_search_query(false));
$gost_type = gost_search_type();
get_header();
?>
<div class="gost-outer gost-matrix">
    <div class="gost-listfeed">
        <?php echo gost_page_top(
            array(array('Tìm kiếm')),
            $gost_q !== '' ? 'Kết quả tìm kiếm: ' . $gost_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="gost-probe gost-may-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="gost-s-page">Tìm kiếm</label>
            <input type="search" id="gost-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($gost_q); ?>">
            <?php if ($gost_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($gost_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo gost_icon('search'); ?></button>
        </form>
        <?php
        if ($gost_q !== '') {
            echo gost_search_body($gost_q, $gost_type);
        } else {
            echo '<section class="gost-unit">' . gost_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="gost-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
