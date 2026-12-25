<?php
defined('ABSPATH') || exit;
$bdhn_q = trim(get_search_query(false));
$bdhn_type = bdhn_search_type();
get_header();
?>
<div class="bdhn-shellbox bdhn-matrix">
    <div class="bdhn-newsline">
        <?php echo bdhn_page_top(
            array(array('Tìm kiếm')),
            $bdhn_q !== '' ? 'Kết quả tìm kiếm: ' . $bdhn_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdhn-searcher bdhn-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdhn-s-page">Tìm kiếm</label>
            <input type="search" id="bdhn-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdhn_q); ?>">
            <?php if ($bdhn_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdhn_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdhn_icon('search'); ?></button>
        </form>
        <?php
        if ($bdhn_q !== '') {
            echo bdhn_search_body($bdhn_q, $bdhn_type);
        } else {
            echo '<section class="bdhn-sheet">' . bdhn_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdhn-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
