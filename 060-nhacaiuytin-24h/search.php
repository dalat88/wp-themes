<?php
defined('ABSPATH') || exit;
$nch_q = trim(get_search_query(false));
$nch_type = nch_search_type();
get_header();
?>
<div class="nch-container nch-layout">
    <div class="nch-flow">
        <?php echo nch_page_top(
            array(array('Tìm kiếm')),
            $nch_q !== '' ? 'Kết quả tìm kiếm: ' . $nch_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="nch-scout nch-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="nch-s-page">Tìm kiếm</label>
            <input type="search" id="nch-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($nch_q); ?>">
            <?php if ($nch_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($nch_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo nch_icon('search'); ?></button>
        </form>
        <?php
        if ($nch_q !== '') {
            echo nch_search_body($nch_q, $nch_type);
        } else {
            echo '<section class="nch-sheet">' . nch_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="nch-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
