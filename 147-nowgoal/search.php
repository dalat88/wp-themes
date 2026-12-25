<?php
defined('ABSPATH') || exit;
$nwg_q = trim(get_search_query(false));
$nwg_type = nwg_search_type();
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top(
            array(array('Tìm kiếm')),
            $nwg_q !== '' ? 'Kết quả tìm kiếm: ' . $nwg_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="nwg-scan nwg-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="nwg-s-page">Tìm kiếm</label>
            <input type="search" id="nwg-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($nwg_q); ?>">
            <?php if ($nwg_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($nwg_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo nwg_icon('search'); ?></button>
        </form>
        <?php
        if ($nwg_q !== '') {
            echo nwg_search_body($nwg_q, $nwg_type);
        } else {
            echo '<section class="nwg-shelf">' . nwg_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
