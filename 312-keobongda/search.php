<?php
defined('ABSPATH') || exit;
$kbo_q = trim(get_search_query(false));
$kbo_type = kbo_search_type();
get_header();
?>
<div class="kbo-shellbox kbo-mesh">
    <div class="kbo-newsline">
        <?php echo kbo_page_top(
            array(array('Tìm kiếm')),
            $kbo_q !== '' ? 'Kết quả tìm kiếm: ' . $kbo_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kbo-scan kbo-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kbo-s-page">Tìm kiếm</label>
            <input type="search" id="kbo-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kbo_q); ?>">
            <?php if ($kbo_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kbo_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kbo_icon('search'); ?></button>
        </form>
        <?php
        if ($kbo_q !== '') {
            echo kbo_search_body($kbo_q, $kbo_type);
        } else {
            echo '<section class="kbo-unit">' . kbo_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kbo-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
