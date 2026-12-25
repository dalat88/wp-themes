<?php
defined('ABSPATH') || exit;
$utgd_q = trim(get_search_query(false));
$utgd_type = utgd_search_type();
get_header();
?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top(
            array(array('Tìm kiếm')),
            $utgd_q !== '' ? 'Kết quả tìm kiếm: ' . $utgd_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="utgd-scout utgd-sta-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="utgd-s-page">Tìm kiếm</label>
            <input type="search" id="utgd-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($utgd_q); ?>">
            <?php if ($utgd_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($utgd_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo utgd_icon('search'); ?></button>
        </form>
        <?php
        if ($utgd_q !== '') {
            echo utgd_search_body($utgd_q, $utgd_type);
        } else {
            echo '<section class="utgd-slab">' . utgd_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
