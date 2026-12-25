<?php
defined('ABSPATH') || exit;
$kni_q = trim(get_search_query(false));
$kni_type = kni_search_type();
get_header();
?>
<div class="kni-envelope kni-lattice">
    <div class="kni-roll">
        <?php echo kni_page_top(
            array(array('Tìm kiếm')),
            $kni_q !== '' ? 'Kết quả tìm kiếm: ' . $kni_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kni-searcher kni-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kni-s-page">Tìm kiếm</label>
            <input type="search" id="kni-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kni_q); ?>">
            <?php if ($kni_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kni_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kni_icon('search'); ?></button>
        </form>
        <?php
        if ($kni_q !== '') {
            echo kni_search_body($kni_q, $kni_type);
        } else {
            echo '<section class="kni-pane">' . kni_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kni-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
