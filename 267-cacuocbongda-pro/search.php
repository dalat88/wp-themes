<?php
defined('ABSPATH') || exit;
$ccp_q = trim(get_search_query(false));
$ccp_type = ccp_search_type();
get_header();
?>
<div class="ccp-holder ccp-matrix">
    <div class="ccp-listfeed">
        <?php echo ccp_page_top(
            array(array('Tìm kiếm')),
            $ccp_q !== '' ? 'Kết quả tìm kiếm: ' . $ccp_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="ccp-scan ccp-sta-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="ccp-s-page">Tìm kiếm</label>
            <input type="search" id="ccp-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($ccp_q); ?>">
            <?php if ($ccp_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($ccp_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo ccp_icon('search'); ?></button>
        </form>
        <?php
        if ($ccp_q !== '') {
            echo ccp_search_body($ccp_q, $ccp_type);
        } else {
            echo '<section class="ccp-section">' . ccp_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="ccp-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
