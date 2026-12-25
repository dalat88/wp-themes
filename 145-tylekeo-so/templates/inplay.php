<?php
defined('ABSPATH') || exit;
$ctx = tls_ctx();
get_header();
?>
<div class="tls-holder tls-layout">
    <div class="tls-listfeed">
        <?php echo tls_page_top(array(array(TLS_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], tls_seo_text('inplay', 'short')); ?>
        <section class="tls-tray" data-inplay="0"><?php echo tls_mk_inplay_html(); ?></section>
        <p class="tls-bazaar-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo tls_intro('inplay'); ?>
    </div>
    <aside class="tls-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
