<?php
defined('ABSPATH') || exit;
$ctx = utng_ctx();
get_header();
?>
<div class="utng-outer utng-gridbox">
    <div class="utng-newsline">
        <?php echo utng_page_top(array(array(UTNG_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], utng_seo_text('inplay', 'short')); ?>
        <section class="utng-tray" data-inplay="0"><?php echo utng_mk_inplay_html(); ?></section>
        <p class="utng-valuations-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo utng_intro('inplay'); ?>
    </div>
    <aside class="utng-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
