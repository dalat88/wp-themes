<?php
defined('ABSPATH') || exit;
$lde_q = trim(get_search_query(false));
$lde_type = lde_search_type();
get_header();
?>
<div class="lde-casing lde-lattice">
    <div class="lde-flow">
        <?php echo lde_page_top(
            array(array('Tìm kiếm')),
            $lde_q !== '' ? 'Kết quả tìm kiếm: ' . $lde_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="lde-scout lde-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="lde-s-page">Tìm kiếm</label>
            <input type="search" id="lde-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($lde_q); ?>">
            <?php if ($lde_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($lde_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo lde_icon('search'); ?></button>
        </form>
        <?php
        if ($lde_q !== '') {
            echo lde_search_body($lde_q, $lde_type);
        } else {
            echo '<section class="lde-section">' . lde_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="lde-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
