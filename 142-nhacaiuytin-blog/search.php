<?php
defined('ABSPATH') || exit;
$ncb_q = trim(get_search_query(false));
$ncb_type = ncb_search_type();
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top(
            array(array('Tìm kiếm')),
            $ncb_q !== '' ? 'Kết quả tìm kiếm: ' . $ncb_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="ncb-quest ncb-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="ncb-s-page">Tìm kiếm</label>
            <input type="search" id="ncb-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($ncb_q); ?>">
            <?php if ($ncb_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($ncb_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo ncb_icon('search'); ?></button>
        </form>
        <?php
        if ($ncb_q !== '') {
            echo ncb_search_body($ncb_q, $ncb_type);
        } else {
            echo '<section class="ncb-unit">' . ncb_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
