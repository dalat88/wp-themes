<?php
defined('ABSPATH') || exit;
$ctx = kbo_ctx();
get_header();
?>
<div class="kbo-shellbox kbo-mesh">
    <div class="kbo-newsline">
        <?php echo kbo_page_top(array(array(KBO_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], kbo_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(kbo_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="kbo-unit" data-tabs>
            <div class="kbo-tabgroup" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="kbo-pricing-all-tab" aria-controls="kbo-pricing-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="kbo-pricing-lg<?php echo (int) $id; ?>-tab" aria-controls="kbo-pricing-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="kbo-unit-annotation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="kbo-pricing-all" aria-labelledby="kbo-pricing-all-tab"><?php echo kbo_mk_scorers_table(kbo_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="kbo-pricing-lg<?php echo (int) $id; ?>" aria-labelledby="kbo-pricing-lg<?php echo (int) $id; ?>-tab" hidden><?php echo kbo_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo kbo_intro('scorers'); ?>
    </div>
    <aside class="kbo-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
