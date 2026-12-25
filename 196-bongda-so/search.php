<?php
defined('ABSPATH') || exit;
$bdso_q = trim(get_search_query(false));
$bdso_type = bdso_search_type();
get_header();
?>
<div class="bdso-envelope bdso-lattice">
    <div class="bdso-roll">
        <?php echo bdso_page_top(
            array(array('Tìm kiếm')),
            $bdso_q !== '' ? 'Kết quả tìm kiếm: ' . $bdso_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdso-scan bdso-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdso-s-page">Tìm kiếm</label>
            <input type="search" id="bdso-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdso_q); ?>">
            <?php if ($bdso_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdso_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdso_icon('search'); ?></button>
        </form>
        <?php
        if ($bdso_q !== '') {
            echo bdso_search_body($bdso_q, $bdso_type);
        } else {
            echo '<section class="bdso-section">' . bdso_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdso-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
