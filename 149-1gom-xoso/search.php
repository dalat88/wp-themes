<?php
defined('ABSPATH') || exit;
$goxs_q = trim(get_search_query(false));
$goxs_type = goxs_search_type();
get_header();
?>
<div class="goxs-shellbox goxs-mesh">
    <div class="goxs-flow">
        <?php echo goxs_page_top(
            array(array('Tìm kiếm')),
            $goxs_q !== '' ? 'Kết quả tìm kiếm: ' . $goxs_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="goxs-scan goxs-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="goxs-s-page">Tìm kiếm</label>
            <input type="search" id="goxs-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($goxs_q); ?>">
            <?php if ($goxs_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($goxs_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo goxs_icon('search'); ?></button>
        </form>
        <?php
        if ($goxs_q !== '') {
            echo goxs_search_body($goxs_q, $goxs_type);
        } else {
            echo '<section class="goxs-slab">' . goxs_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="goxs-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
