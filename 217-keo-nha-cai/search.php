<?php
defined('ABSPATH') || exit;
$knk_q = trim(get_search_query(false));
$knk_type = knk_search_type();
get_header();
?>
<div class="knk-holder knk-layout">
    <div class="knk-listfeed">
        <?php echo knk_page_top(
            array(array('Tìm kiếm')),
            $knk_q !== '' ? 'Kết quả tìm kiếm: ' . $knk_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="knk-quest knk-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="knk-s-page">Tìm kiếm</label>
            <input type="search" id="knk-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($knk_q); ?>">
            <?php if ($knk_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($knk_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo knk_icon('search'); ?></button>
        </form>
        <?php
        if ($knk_q !== '') {
            echo knk_search_body($knk_q, $knk_type);
        } else {
            echo '<section class="knk-sheet">' . knk_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="knk-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
