<?php
defined('ABSPATH') || exit;
$ctx = skn_ctx();
get_header();
?>
<div class="skn-envelope skn-matrix">
    <div class="skn-newsline">
        <?php echo skn_page_top(array(array(SKN_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skn_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skn_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skn-module" data-tabs>
            <div class="skn-tabstack" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skn-pricelist-all-tab" aria-controls="skn-pricelist-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skn-pricelist-lg<?php echo (int) $id; ?>-tab" aria-controls="skn-pricelist-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skn-module-notation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skn-pricelist-all" aria-labelledby="skn-pricelist-all-tab"><?php echo skn_mk_scorers_table(skn_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skn-pricelist-lg<?php echo (int) $id; ?>" aria-labelledby="skn-pricelist-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skn_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skn_intro('scorers'); ?>
    </div>
    <aside class="skn-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
