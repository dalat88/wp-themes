<?php
defined('ABSPATH') || exit;
$tlp_q = trim(get_search_query(false));
$tlp_type = tlp_search_type();
get_header();
?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top(
            array(array('Tìm kiếm')),
            $tlp_q !== '' ? 'Kết quả tìm kiếm: ' . $tlp_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="tlp-probe tlp-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="tlp-s-page">Tìm kiếm</label>
            <input type="search" id="tlp-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($tlp_q); ?>">
            <?php if ($tlp_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($tlp_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo tlp_icon('search'); ?></button>
        </form>
        <?php
        if ($tlp_q !== '') {
            echo tlp_search_body($tlp_q, $tlp_type);
        } else {
            echo '<section class="tlp-pane">' . tlp_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
