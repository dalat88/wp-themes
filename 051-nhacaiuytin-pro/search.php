<?php
defined('ABSPATH') || exit;
$ncp_q = trim(get_search_query(false));
$ncp_type = ncp_search_type();
get_header();
?>
<div class="ncp-casing ncp-gridbox">
    <div class="ncp-listfeed">
        <?php echo ncp_page_top(
            array(array('Tìm kiếm')),
            $ncp_q !== '' ? 'Kết quả tìm kiếm: ' . $ncp_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="ncp-scout ncp-has-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="ncp-s-page">Tìm kiếm</label>
            <input type="search" id="ncp-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($ncp_q); ?>">
            <?php if ($ncp_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($ncp_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo ncp_icon('search'); ?></button>
        </form>
        <?php
        if ($ncp_q !== '') {
            echo ncp_search_body($ncp_q, $ncp_type);
        } else {
            echo '<section class="ncp-pane">' . ncp_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="ncp-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
