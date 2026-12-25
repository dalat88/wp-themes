<?php
defined('ABSPATH') || exit;
$tls_q = trim(get_search_query(false));
$tls_type = tls_search_type();
get_header();
?>
<div class="tls-holder tls-layout">
    <div class="tls-listfeed">
        <?php echo tls_page_top(
            array(array('Tìm kiếm')),
            $tls_q !== '' ? 'Kết quả tìm kiếm: ' . $tls_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="tls-scan tls-by-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="tls-s-page">Tìm kiếm</label>
            <input type="search" id="tls-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($tls_q); ?>">
            <?php if ($tls_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($tls_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo tls_icon('search'); ?></button>
        </form>
        <?php
        if ($tls_q !== '') {
            echo tls_search_body($tls_q, $tls_type);
        } else {
            echo '<section class="tls-tray">' . tls_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="tls-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
