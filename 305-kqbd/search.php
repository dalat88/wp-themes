<?php
defined('ABSPATH') || exit;
$kqb_q = trim(get_search_query(false));
$kqb_type = kqb_search_type();
get_header();
?>
<div class="kqb-shellbox kqb-lattice">
    <div class="kqb-roll">
        <?php echo kqb_page_top(
            array(array('Tìm kiếm')),
            $kqb_q !== '' ? 'Kết quả tìm kiếm: ' . $kqb_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kqb-scan kqb-sta-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kqb-s-page">Tìm kiếm</label>
            <input type="search" id="kqb-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kqb_q); ?>">
            <?php if ($kqb_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kqb_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kqb_icon('search'); ?></button>
        </form>
        <?php
        if ($kqb_q !== '') {
            echo kqb_search_body($kqb_q, $kqb_type);
        } else {
            echo '<section class="kqb-shelf">' . kqb_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kqb-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
