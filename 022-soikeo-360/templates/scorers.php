<?php
defined('ABSPATH') || exit;
$ctx = skts_ctx();
get_header();
?>
<div class="skts-casing skts-matrix">
    <div class="skts-roll">
        <?php echo skts_page_top(array(array(SKTS_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skts_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skts_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skts-slab" data-tabs>
            <div class="skts-tabgroup" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skts-trading-all-tab" aria-controls="skts-trading-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skts-trading-lg<?php echo (int) $id; ?>-tab" aria-controls="skts-trading-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skts-slab-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skts-trading-all" aria-labelledby="skts-trading-all-tab"><?php echo skts_mk_scorers_table(skts_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skts-trading-lg<?php echo (int) $id; ?>" aria-labelledby="skts-trading-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skts_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skts_intro('scorers'); ?>
    </div>
    <aside class="skts-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
