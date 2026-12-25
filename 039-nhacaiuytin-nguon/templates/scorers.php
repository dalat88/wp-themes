<?php
defined('ABSPATH') || exit;
$ctx = utng_ctx();
get_header();
?>
<div class="utng-outer utng-gridbox">
    <div class="utng-newsline">
        <?php echo utng_page_top(array(array(UTNG_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], utng_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(utng_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="utng-tray" data-tabs>
            <div class="utng-tabgroup" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="utng-valuations-all-tab" aria-controls="utng-valuations-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="utng-valuations-lg<?php echo (int) $id; ?>-tab" aria-controls="utng-valuations-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="utng-tray-notation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="utng-valuations-all" aria-labelledby="utng-valuations-all-tab"><?php echo utng_mk_scorers_table(utng_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="utng-valuations-lg<?php echo (int) $id; ?>" aria-labelledby="utng-valuations-lg<?php echo (int) $id; ?>-tab" hidden><?php echo utng_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo utng_intro('scorers'); ?>
    </div>
    <aside class="utng-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
