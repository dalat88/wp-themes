<?php
defined('ABSPATH') || exit;
$tyl_q = trim(get_search_query(false));
$tyl_type = tyl_search_type();
get_header();
?>
<div class="tyl-container tyl-gridbox">
    <div class="tyl-flow">
        <?php echo tyl_page_top(
            array(array('Tìm kiếm')),
            $tyl_q !== '' ? 'Kết quả tìm kiếm: ' . $tyl_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="tyl-searcher tyl-st-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="tyl-s-page">Tìm kiếm</label>
            <input type="search" id="tyl-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($tyl_q); ?>">
            <?php if ($tyl_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($tyl_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo tyl_icon('search'); ?></button>
        </form>
        <?php
        if ($tyl_q !== '') {
            echo tyl_search_body($tyl_q, $tyl_type);
        } else {
            echo '<section class="tyl-frame">' . tyl_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="tyl-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
