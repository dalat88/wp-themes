<?php
defined('ABSPATH') || exit;
$ctx = xlc_ctx();
get_header();
?>
<div class="xlc-casing xlc-gridbox">
    <div class="xlc-channel">
        <?php echo xlc_page_top(array(array(XLC_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], xlc_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(xlc_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="xlc-compartment" data-tabs>
            <div class="xlc-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="xlc-figures-all-tab" aria-controls="xlc-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="xlc-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="xlc-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="xlc-compartment-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="xlc-figures-all" aria-labelledby="xlc-figures-all-tab"><?php echo xlc_mk_scorers_table(xlc_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="xlc-figures-lg<?php echo (int) $id; ?>" aria-labelledby="xlc-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo xlc_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo xlc_intro('scorers'); ?>
    </div>
    <aside class="xlc-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
