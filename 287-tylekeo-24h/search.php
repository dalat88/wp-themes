<?php
defined('ABSPATH') || exit;
$tlh_q = trim(get_search_query(false));
$tlh_type = tlh_search_type();
get_header();
?>
<div class="tlh-casing tlh-lattice">
    <div class="tlh-flow">
        <?php echo tlh_page_top(
            array(array('Tìm kiếm')),
            $tlh_q !== '' ? 'Kết quả tìm kiếm: ' . $tlh_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="tlh-trace tlh-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="tlh-s-page">Tìm kiếm</label>
            <input type="search" id="tlh-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($tlh_q); ?>">
            <?php if ($tlh_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($tlh_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo tlh_icon('search'); ?></button>
        </form>
        <?php
        if ($tlh_q !== '') {
            echo tlh_search_body($tlh_q, $tlh_type);
        } else {
            echo '<section class="tlh-section">' . tlh_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="tlh-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
