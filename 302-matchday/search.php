<?php
defined('ABSPATH') || exit;
$md_q = trim(get_search_query(false));
$md_type = md_search_type();
get_header();
?>
<div class="md-envelope md-mosaic">
    <div class="md-listfeed">
        <?php echo md_page_top(
            array(array('Tìm kiếm')),
            $md_q !== '' ? 'Kết quả tìm kiếm: ' . $md_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="md-scan md-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="md-s-page">Tìm kiếm</label>
            <input type="search" id="md-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($md_q); ?>">
            <?php if ($md_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($md_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo md_icon('search'); ?></button>
        </form>
        <?php
        if ($md_q !== '') {
            echo md_search_body($md_q, $md_type);
        } else {
            echo '<section class="md-frame">' . md_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="md-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
