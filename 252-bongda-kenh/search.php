<?php
defined('ABSPATH') || exit;
$bzke_q = trim(get_search_query(false));
$bzke_type = bzke_search_type();
get_header();
?>
<div class="bzke-container bzke-lattice">
    <div class="bzke-channel">
        <?php echo bzke_page_top(
            array(array('Tìm kiếm')),
            $bzke_q !== '' ? 'Kết quả tìm kiếm: ' . $bzke_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bzke-probe bzke-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bzke-s-page">Tìm kiếm</label>
            <input type="search" id="bzke-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bzke_q); ?>">
            <?php if ($bzke_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bzke_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bzke_icon('search'); ?></button>
        </form>
        <?php
        if ($bzke_q !== '') {
            echo bzke_search_body($bzke_q, $bzke_type);
        } else {
            echo '<section class="bzke-section">' . bzke_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bzke-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
