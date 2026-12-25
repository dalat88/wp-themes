<?php
defined('ABSPATH') || exit;
$knmw_q = trim(get_search_query(false));
$knmw_type = knmw_search_type();
get_header();
?>
<div class="knmw-outer knmw-layout">
    <div class="knmw-listfeed">
        <?php echo knmw_page_top(
            array(array('Tìm kiếm')),
            $knmw_q !== '' ? 'Kết quả tìm kiếm: ' . $knmw_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knmw-scan knmw-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knmw-s-page">Tìm kiếm</label>
            <input type="search" id="knmw-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knmw_q); ?>">
            <?php if ($knmw_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knmw_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knmw_icon('search'); ?></button>
        </form>
        <?php
        if ($knmw_q !== '') {
            echo knmw_search_body($knmw_q, $knmw_type);
        } else {
            echo '<section class="knmw-slab">' . knmw_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knmw-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
