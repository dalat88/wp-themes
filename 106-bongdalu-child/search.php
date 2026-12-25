<?php
defined('ABSPATH') || exit;
$bdl_q = trim(get_search_query(false));
$bdl_type = bdl_search_type();
get_header();
?>
<div class="bdl-shellbox bdl-layout">
    <div class="bdl-channel">
        <?php echo bdl_page_top(
            array(array('Tìm kiếm')),
            $bdl_q !== '' ? 'Kết quả tìm kiếm: ' . $bdl_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdl-quest bdl-has-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdl-s-page">Tìm kiếm</label>
            <input type="search" id="bdl-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdl_q); ?>">
            <?php if ($bdl_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdl_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdl_icon('search'); ?></button>
        </form>
        <?php
        if ($bdl_q !== '') {
            echo bdl_search_body($bdl_q, $bdl_type);
        } else {
            echo '<section class="bdl-shelf">' . bdl_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdl-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
