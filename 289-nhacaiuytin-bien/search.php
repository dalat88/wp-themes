<?php
defined('ABSPATH') || exit;
$utbi_q = trim(get_search_query(false));
$utbi_type = utbi_search_type();
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(
            array(array('Tìm kiếm')),
            $utbi_q !== '' ? 'Kết quả tìm kiếm: ' . $utbi_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="utbi-probe utbi-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="utbi-s-page">Tìm kiếm</label>
            <input type="search" id="utbi-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($utbi_q); ?>">
            <?php if ($utbi_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($utbi_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo utbi_icon('search'); ?></button>
        </form>
        <?php
        if ($utbi_q !== '') {
            echo utbi_search_body($utbi_q, $utbi_type);
        } else {
            echo '<section class="utbi-compartment">' . utbi_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
