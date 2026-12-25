<?php
defined('ABSPATH') || exit;
$bdtn_q = trim(get_search_query(false));
$bdtn_type = bdtn_search_type();
get_header();
?>
<div class="bdtn-casing bdtn-gridbox">
    <div class="bdtn-channel">
        <?php echo bdtn_page_top(
            array(array('Tìm kiếm')),
            $bdtn_q !== '' ? 'Kết quả tìm kiếm: ' . $bdtn_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdtn-searcher bdtn-can-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdtn-s-page">Tìm kiếm</label>
            <input type="search" id="bdtn-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdtn_q); ?>">
            <?php if ($bdtn_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdtn_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdtn_icon('search'); ?></button>
        </form>
        <?php
        if ($bdtn_q !== '') {
            echo bdtn_search_body($bdtn_q, $bdtn_type);
        } else {
            echo '<section class="bdtn-frame">' . bdtn_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdtn-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
