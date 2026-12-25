<?php
defined('ABSPATH') || exit;
$sklv_q = trim(get_search_query(false));
$sklv_type = sklv_search_type();
get_header();
?>
<div class="sklv-outer sklv-mesh">
    <div class="sklv-channel">
        <?php echo sklv_page_top(
            array(array('Tìm kiếm')),
            $sklv_q !== '' ? 'Kết quả tìm kiếm: ' . $sklv_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="sklv-scout sklv-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="sklv-s-page">Tìm kiếm</label>
            <input type="search" id="sklv-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($sklv_q); ?>">
            <?php if ($sklv_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($sklv_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo sklv_icon('search'); ?></button>
        </form>
        <?php
        if ($sklv_q !== '') {
            echo sklv_search_body($sklv_q, $sklv_type);
        } else {
            echo '<section class="sklv-block">' . sklv_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="sklv-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
