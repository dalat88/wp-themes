<?php
defined('ABSPATH') || exit;
$bzcl_q = trim(get_search_query(false));
$bzcl_type = bzcl_search_type();
get_header();
?>
<div class="bzcl-casing bzcl-gridbox">
    <div class="bzcl-flow">
        <?php echo bzcl_page_top(
            array(array('Tìm kiếm')),
            $bzcl_q !== '' ? 'Kết quả tìm kiếm: ' . $bzcl_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bzcl-quest bzcl-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bzcl-s-page">Tìm kiếm</label>
            <input type="search" id="bzcl-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bzcl_q); ?>">
            <?php if ($bzcl_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bzcl_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bzcl_icon('search'); ?></button>
        </form>
        <?php
        if ($bzcl_q !== '') {
            echo bzcl_search_body($bzcl_q, $bzcl_type);
        } else {
            echo '<section class="bzcl-shelf">' . bzcl_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bzcl-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
