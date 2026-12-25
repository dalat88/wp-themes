<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
get_header();
?>
<div class="nct-envelope nct-mesh">
    <div class="nct-channel">
        <?php echo nct_page_top(array(array(NCT_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], nct_seo_text('inplay', 'short')); ?>
        <section class="nct-module" data-inplay="0"><?php echo nct_mk_inplay_html(); ?></section>
        <p class="nct-exchange-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo nct_intro('inplay'); ?>
    </div>
    <aside class="nct-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
