<?php
defined('ABSPATH') || exit;
$ctx = skdc_ctx();
get_header();
?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php echo skdc_page_top(array(array(SKDC_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skdc_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skdc_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skdc-compartment" data-tabs>
            <div class="skdc-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skdc-trading-all-tab" aria-controls="skdc-trading-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skdc-trading-lg<?php echo (int) $id; ?>-tab" aria-controls="skdc-trading-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skdc-compartment-remark">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skdc-trading-all" aria-labelledby="skdc-trading-all-tab"><?php echo skdc_mk_scorers_table(skdc_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skdc-trading-lg<?php echo (int) $id; ?>" aria-labelledby="skdc-trading-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skdc_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skdc_intro('scorers'); ?>
    </div>
    <aside class="skdc-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
