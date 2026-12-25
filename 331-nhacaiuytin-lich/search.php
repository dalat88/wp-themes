<?php
defined('ABSPATH') || exit;
$utli_q = trim(get_search_query(false));
$utli_type = utli_search_type();
get_header();
?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top(
            array(array('Tìm kiếm')),
            $utli_q !== '' ? 'Kết quả tìm kiếm: ' . $utli_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="utli-scout utli-may-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="utli-s-page">Tìm kiếm</label>
            <input type="search" id="utli-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($utli_q); ?>">
            <?php if ($utli_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($utli_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo utli_icon('search'); ?></button>
        </form>
        <?php
        if ($utli_q !== '') {
            echo utli_search_body($utli_q, $utli_type);
        } else {
            echo '<section class="utli-slab">' . utli_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
