<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top(array(array(SKRA_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skra_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skra_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skra-tray" data-tabs>
            <div class="skra-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skra-rates-all-tab" aria-controls="skra-rates-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skra-rates-lg<?php echo (int) $id; ?>-tab" aria-controls="skra-rates-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skra-tray-notation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skra-rates-all" aria-labelledby="skra-rates-all-tab"><?php echo skra_mk_scorers_table(skra_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skra-rates-lg<?php echo (int) $id; ?>" aria-labelledby="skra-rates-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skra_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skra_intro('scorers'); ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
