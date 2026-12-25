<?php
defined('ABSPATH') || exit;
$ctx = utmw_ctx();
get_header();
?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php echo utmw_page_top(array(array(UTMW_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], utmw_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(utmw_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="utmw-frame" data-tabs>
            <div class="utmw-tablist" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="utmw-pricing-all-tab" aria-controls="utmw-pricing-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="utmw-pricing-lg<?php echo (int) $id; ?>-tab" aria-controls="utmw-pricing-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="utmw-frame-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="utmw-pricing-all" aria-labelledby="utmw-pricing-all-tab"><?php echo utmw_mk_scorers_table(utmw_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="utmw-pricing-lg<?php echo (int) $id; ?>" aria-labelledby="utmw-pricing-lg<?php echo (int) $id; ?>-tab" hidden><?php echo utmw_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo utmw_intro('scorers'); ?>
    </div>
    <aside class="utmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
