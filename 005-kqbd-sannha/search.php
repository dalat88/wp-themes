<?php
defined('ABSPATH') || exit;
$kzcn_q = trim(get_search_query(false));
$kzcn_type = kzcn_search_type();
get_header();
?>
<div class="kzcn-envelope kzcn-mesh">
    <div class="kzcn-listfeed">
        <?php echo kzcn_page_top(
            array(array('Tìm kiếm')),
            $kzcn_q !== '' ? 'Kết quả tìm kiếm: ' . $kzcn_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kzcn-scout kzcn-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kzcn-s-page">Tìm kiếm</label>
            <input type="search" id="kzcn-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kzcn_q); ?>">
            <?php if ($kzcn_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kzcn_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kzcn_icon('search'); ?></button>
        </form>
        <?php
        if ($kzcn_q !== '') {
            echo kzcn_search_body($kzcn_q, $kzcn_type);
        } else {
            echo '<section class="kzcn-compartment">' . kzcn_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kzcn-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
