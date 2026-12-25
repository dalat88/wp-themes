<?php
defined('ABSPATH') || exit;
$utou_q = trim(get_search_query(false));
$utou_type = utou_search_type();
get_header();
?>
<div class="utou-outer utou-layout">
    <div class="utou-flow">
        <?php echo utou_page_top(
            array(array('Tìm kiếm')),
            $utou_q !== '' ? 'Kết quả tìm kiếm: ' . $utou_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="utou-quest utou-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="utou-s-page">Tìm kiếm</label>
            <input type="search" id="utou-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($utou_q); ?>">
            <?php if ($utou_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($utou_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo utou_icon('search'); ?></button>
        </form>
        <?php
        if ($utou_q !== '') {
            echo utou_search_body($utou_q, $utou_type);
        } else {
            echo '<section class="utou-module">' . utou_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="utou-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
