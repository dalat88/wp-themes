<?php
defined('ABSPATH') || exit;
$skkq_q = trim(get_search_query(false));
$skkq_type = skkq_search_type();
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(
            array(array('Tìm kiếm')),
            $skkq_q !== '' ? 'Kết quả tìm kiếm: ' . $skkq_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skkq-searcher skkq-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skkq-s-page">Tìm kiếm</label>
            <input type="search" id="skkq-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skkq_q); ?>">
            <?php if ($skkq_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skkq_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skkq_icon('search'); ?></button>
        </form>
        <?php
        if ($skkq_q !== '') {
            echo skkq_search_body($skkq_q, $skkq_type);
        } else {
            echo '<section class="skkq-slab">' . skkq_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
