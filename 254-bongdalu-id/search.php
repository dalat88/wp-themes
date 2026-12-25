<?php
defined('ABSPATH') || exit;
$blu_q = trim(get_search_query(false));
$blu_type = blu_search_type();
get_header();
?>
<div class="blu-envelope blu-gridbox">
    <div class="blu-listfeed">
        <?php echo blu_page_top(
            array(array('Tìm kiếm')),
            $blu_q !== '' ? 'Kết quả tìm kiếm: ' . $blu_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="blu-probe blu-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="blu-s-page">Tìm kiếm</label>
            <input type="search" id="blu-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($blu_q); ?>">
            <?php if ($blu_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($blu_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo blu_icon('search'); ?></button>
        </form>
        <?php
        if ($blu_q !== '') {
            echo blu_search_body($blu_q, $blu_type);
        } else {
            echo '<section class="blu-module">' . blu_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="blu-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
