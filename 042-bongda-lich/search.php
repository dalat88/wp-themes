<?php
defined('ABSPATH') || exit;
$bdli_q = trim(get_search_query(false));
$bdli_type = bdli_search_type();
get_header();
?>
<div class="bdli-shellbox bdli-gridbox">
    <div class="bdli-flow">
        <?php echo bdli_page_top(
            array(array('Tìm kiếm')),
            $bdli_q !== '' ? 'Kết quả tìm kiếm: ' . $bdli_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdli-probe bdli-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdli-s-page">Tìm kiếm</label>
            <input type="search" id="bdli-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdli_q); ?>">
            <?php if ($bdli_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdli_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdli_icon('search'); ?></button>
        </form>
        <?php
        if ($bdli_q !== '') {
            echo bdli_search_body($bdli_q, $bdli_type);
        } else {
            echo '<section class="bdli-sheet">' . bdli_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdli-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
