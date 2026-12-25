<?php
defined('ABSPATH') || exit;
$kf_q = trim(get_search_query(false));
$kf_type = kf_search_type();
get_header();
?>
<div class="kf-frame kf-layout">
    <div class="kf-principal">
        <?php echo kf_page_top(
            array(array('Tìm kiếm')),
            $kf_q !== '' ? 'Kết quả tìm kiếm: ' . $kf_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kf-trace kf-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kf-s-page">Tìm kiếm</label>
            <input type="search" id="kf-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kf_q); ?>">
            <?php if ($kf_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kf_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kf_icon('search'); ?></button>
        </form>
        <?php
        if ($kf_q !== '') {
            echo kf_search_body($kf_q, $kf_type);
        } else {
            echo '<section class="kf-container">' . kf_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kf-aside"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
