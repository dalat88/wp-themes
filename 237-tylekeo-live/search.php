<?php
defined('ABSPATH') || exit;
$tll_q = trim(get_search_query(false));
$tll_type = tll_search_type();
get_header();
?>
<div class="tll-holder tll-mesh">
    <div class="tll-listfeed">
        <?php echo tll_page_top(
            array(array('Tìm kiếm')),
            $tll_q !== '' ? 'Kết quả tìm kiếm: ' . $tll_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="tll-searcher tll-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="tll-s-page">Tìm kiếm</label>
            <input type="search" id="tll-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($tll_q); ?>">
            <?php if ($tll_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($tll_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo tll_icon('search'); ?></button>
        </form>
        <?php
        if ($tll_q !== '') {
            echo tll_search_body($tll_q, $tll_type);
        } else {
            echo '<section class="tll-slab">' . tll_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="tll-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
