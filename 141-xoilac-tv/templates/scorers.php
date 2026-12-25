<?php
defined('ABSPATH') || exit;
$ctx = xlt_ctx();
get_header();
?>
<div class="xlt-holder xlt-mosaic">
    <div class="xlt-flow">
        <?php echo xlt_page_top(array(array(XLT_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], xlt_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(xlt_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="xlt-shelf" data-tabs>
            <div class="xlt-tabholder" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="xlt-trading-all-tab" aria-controls="xlt-trading-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="xlt-trading-lg<?php echo (int) $id; ?>-tab" aria-controls="xlt-trading-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="xlt-shelf-annotation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="xlt-trading-all" aria-labelledby="xlt-trading-all-tab"><?php echo xlt_mk_scorers_table(xlt_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="xlt-trading-lg<?php echo (int) $id; ?>" aria-labelledby="xlt-trading-lg<?php echo (int) $id; ?>-tab" hidden><?php echo xlt_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo xlt_intro('scorers'); ?>
    </div>
    <aside class="xlt-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
