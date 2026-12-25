<?php
defined('ABSPATH') || exit;
$gom_q = trim(get_search_query(false));
$gom_type = gom_search_type();
get_header();
?>
<div class="gom-outer gom-matrix">
    <div class="gom-listfeed">
        <?php echo gom_page_top(
            array(array('Tìm kiếm')),
            $gom_q !== '' ? 'Kết quả tìm kiếm: ' . $gom_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="gom-probe gom-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="gom-s-page">Tìm kiếm</label>
            <input type="search" id="gom-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($gom_q); ?>">
            <?php if ($gom_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($gom_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo gom_icon('search'); ?></button>
        </form>
        <?php
        if ($gom_q !== '') {
            echo gom_search_body($gom_q, $gom_type);
        } else {
            echo '<section class="gom-module">' . gom_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="gom-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
