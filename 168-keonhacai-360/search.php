<?php
defined('ABSPATH') || exit;
$knts_q = trim(get_search_query(false));
$knts_type = knts_search_type();
get_header();
?>
<div class="knts-outer knts-mesh">
    <div class="knts-flow">
        <?php echo knts_page_top(
            array(array('Tìm kiếm')),
            $knts_q !== '' ? 'Kết quả tìm kiếm: ' . $knts_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knts-quest knts-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knts-s-page">Tìm kiếm</label>
            <input type="search" id="knts-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knts_q); ?>">
            <?php if ($knts_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knts_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knts_icon('search'); ?></button>
        </form>
        <?php
        if ($knts_q !== '') {
            echo knts_search_body($knts_q, $knts_type);
        } else {
            echo '<section class="knts-shelf">' . knts_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knts-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
