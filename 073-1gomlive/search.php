<?php
defined('ABSPATH') || exit;
$gml_q = trim(get_search_query(false));
$gml_type = gml_search_type();
get_header();
?>
<div class="gml-container gml-matrix">
    <div class="gml-listfeed">
        <?php echo gml_page_top(
            array(array('Tìm kiếm')),
            $gml_q !== '' ? 'Kết quả tìm kiếm: ' . $gml_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="gml-probe gml-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="gml-s-page">Tìm kiếm</label>
            <input type="search" id="gml-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($gml_q); ?>">
            <?php if ($gml_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($gml_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo gml_icon('search'); ?></button>
        </form>
        <?php
        if ($gml_q !== '') {
            echo gml_search_body($gml_q, $gml_type);
        } else {
            echo '<section class="gml-pane">' . gml_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="gml-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
