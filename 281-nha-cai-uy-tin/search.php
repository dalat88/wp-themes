<?php
defined('ABSPATH') || exit;
$nct_q = trim(get_search_query(false));
$nct_type = nct_search_type();
get_header();
?>
<div class="nct-envelope nct-mesh">
    <div class="nct-channel">
        <?php echo nct_page_top(
            array(array('Tìm kiếm')),
            $nct_q !== '' ? 'Kết quả tìm kiếm: ' . $nct_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="nct-trace nct-can-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="nct-s-page">Tìm kiếm</label>
            <input type="search" id="nct-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($nct_q); ?>">
            <?php if ($nct_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($nct_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo nct_icon('search'); ?></button>
        </form>
        <?php
        if ($nct_q !== '') {
            echo nct_search_body($nct_q, $nct_type);
        } else {
            echo '<section class="nct-module">' . nct_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="nct-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
