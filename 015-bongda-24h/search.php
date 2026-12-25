<?php
defined('ABSPATH') || exit;
$bdhh_q = trim(get_search_query(false));
$bdhh_type = bdhh_search_type();
get_header();
?>
<div class="bdhh-shellbox bdhh-gridbox">
    <div class="bdhh-flow">
        <?php echo bdhh_page_top(
            array(array('Tìm kiếm')),
            $bdhh_q !== '' ? 'Kết quả tìm kiếm: ' . $bdhh_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdhh-scan bdhh-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdhh-s-page">Tìm kiếm</label>
            <input type="search" id="bdhh-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdhh_q); ?>">
            <?php if ($bdhh_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdhh_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdhh_icon('search'); ?></button>
        </form>
        <?php
        if ($bdhh_q !== '') {
            echo bdhh_search_body($bdhh_q, $bdhh_type);
        } else {
            echo '<section class="bdhh-block">' . bdhh_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdhh-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
