<?php
defined('ABSPATH') || exit;
$ctx = utdc_ctx();
get_header();
?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top(array(array(UTDC_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], utdc_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(utdc_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="utdc-module" data-tabs>
            <div class="utdc-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="utdc-pricelist-all-tab" aria-controls="utdc-pricelist-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="utdc-pricelist-lg<?php echo (int) $id; ?>-tab" aria-controls="utdc-pricelist-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="utdc-module-annotation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="utdc-pricelist-all" aria-labelledby="utdc-pricelist-all-tab"><?php echo utdc_mk_scorers_table(utdc_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="utdc-pricelist-lg<?php echo (int) $id; ?>" aria-labelledby="utdc-pricelist-lg<?php echo (int) $id; ?>-tab" hidden><?php echo utdc_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo utdc_intro('scorers'); ?>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
