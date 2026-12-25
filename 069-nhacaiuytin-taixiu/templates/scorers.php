<?php
defined('ABSPATH') || exit;
$ctx = utou_ctx();
get_header();
?>
<div class="utou-outer utou-layout">
    <div class="utou-flow">
        <?php echo utou_page_top(array(array(UTOU_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], utou_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(utou_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="utou-module" data-tabs>
            <div class="utou-tabholder" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="utou-trading-all-tab" aria-controls="utou-trading-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="utou-trading-lg<?php echo (int) $id; ?>-tab" aria-controls="utou-trading-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="utou-module-footnote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="utou-trading-all" aria-labelledby="utou-trading-all-tab"><?php echo utou_mk_scorers_table(utou_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="utou-trading-lg<?php echo (int) $id; ?>" aria-labelledby="utou-trading-lg<?php echo (int) $id; ?>-tab" hidden><?php echo utou_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo utou_intro('scorers'); ?>
    </div>
    <aside class="utou-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
