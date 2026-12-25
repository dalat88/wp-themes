<?php
defined('ABSPATH') || exit;
$kbl_q = trim(get_search_query(false));
$kbl_type = kbl_search_type();
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(
            array(array('Tìm kiếm')),
            $kbl_q !== '' ? 'Kết quả tìm kiếm: ' . $kbl_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kbl-scout kbl-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kbl-s-page">Tìm kiếm</label>
            <input type="search" id="kbl-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kbl_q); ?>">
            <?php if ($kbl_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kbl_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kbl_icon('search'); ?></button>
        </form>
        <?php
        if ($kbl_q !== '') {
            echo kbl_search_body($kbl_q, $kbl_type);
        } else {
            echo '<section class="kbl-tray">' . kbl_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
