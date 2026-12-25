<?php
defined('ABSPATH') || exit;
$skmw_q = trim(get_search_query(false));
$skmw_type = skmw_search_type();
get_header();
?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top(
            array(array('Tìm kiếm')),
            $skmw_q !== '' ? 'Kết quả tìm kiếm: ' . $skmw_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skmw-searcher skmw-sta-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skmw-s-page">Tìm kiếm</label>
            <input type="search" id="skmw-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skmw_q); ?>">
            <?php if ($skmw_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skmw_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skmw_icon('search'); ?></button>
        </form>
        <?php
        if ($skmw_q !== '') {
            echo skmw_search_body($skmw_q, $skmw_type);
        } else {
            echo '<section class="skmw-frame">' . skmw_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
