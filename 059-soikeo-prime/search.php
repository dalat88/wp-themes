<?php
defined('ABSPATH') || exit;
$skpr_q = trim(get_search_query(false));
$skpr_type = skpr_search_type();
get_header();
?>
<div class="skpr-shellbox skpr-layout">
    <div class="skpr-newsline">
        <?php echo skpr_page_top(
            array(array('Tìm kiếm')),
            $skpr_q !== '' ? 'Kết quả tìm kiếm: ' . $skpr_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="skpr-probe skpr-with-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="skpr-s-page">Tìm kiếm</label>
            <input type="search" id="skpr-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($skpr_q); ?>">
            <?php if ($skpr_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($skpr_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo skpr_icon('search'); ?></button>
        </form>
        <?php
        if ($skpr_q !== '') {
            echo skpr_search_body($skpr_q, $skpr_type);
        } else {
            echo '<section class="skpr-unit">' . skpr_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="skpr-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
