<?php
defined('ABSPATH') || exit;
$kzhi_q = trim(get_search_query(false));
$kzhi_type = kzhi_search_type();
get_header();
?>
<div class="kzhi-shellbox kzhi-mosaic">
    <div class="kzhi-channel">
        <?php echo kzhi_page_top(
            array(array('Tìm kiếm')),
            $kzhi_q !== '' ? 'Kết quả tìm kiếm: ' . $kzhi_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kzhi-searcher kzhi-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kzhi-s-page">Tìm kiếm</label>
            <input type="search" id="kzhi-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kzhi_q); ?>">
            <?php if ($kzhi_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kzhi_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kzhi_icon('search'); ?></button>
        </form>
        <?php
        if ($kzhi_q !== '') {
            echo kzhi_search_body($kzhi_q, $kzhi_type);
        } else {
            echo '<section class="kzhi-pane">' . kzhi_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kzhi-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
