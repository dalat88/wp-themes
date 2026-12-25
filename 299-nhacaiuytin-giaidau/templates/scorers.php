<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
get_header();
?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top(array(array(UTGD_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], utgd_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(utgd_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="utgd-slab" data-tabs>
            <div class="utgd-tablist" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="utgd-trading-all-tab" aria-controls="utgd-trading-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="utgd-trading-lg<?php echo (int) $id; ?>-tab" aria-controls="utgd-trading-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="utgd-slab-annotation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="utgd-trading-all" aria-labelledby="utgd-trading-all-tab"><?php echo utgd_mk_scorers_table(utgd_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="utgd-trading-lg<?php echo (int) $id; ?>" aria-labelledby="utgd-trading-lg<?php echo (int) $id; ?>-tab" hidden><?php echo utgd_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo utgd_intro('scorers'); ?>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
