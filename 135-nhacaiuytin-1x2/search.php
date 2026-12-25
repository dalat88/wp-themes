<?php
defined('ABSPATH') || exit;
$utmw_q = trim(get_search_query(false));
$utmw_type = utmw_search_type();
get_header();
?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php echo utmw_page_top(
            array(array('Tìm kiếm')),
            $utmw_q !== '' ? 'Kết quả tìm kiếm: ' . $utmw_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="utmw-trace utmw-may-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="utmw-s-page">Tìm kiếm</label>
            <input type="search" id="utmw-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($utmw_q); ?>">
            <?php if ($utmw_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($utmw_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo utmw_icon('search'); ?></button>
        </form>
        <?php
        if ($utmw_q !== '') {
            echo utmw_search_body($utmw_q, $utmw_type);
        } else {
            echo '<section class="utmw-frame">' . utmw_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="utmw-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
