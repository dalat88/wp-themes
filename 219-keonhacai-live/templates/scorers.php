<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(array(array(KNL_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], knl_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(knl_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="knl-unit" data-tabs>
            <div class="knl-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="knl-tariff-all-tab" aria-controls="knl-tariff-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="knl-tariff-lg<?php echo (int) $id; ?>-tab" aria-controls="knl-tariff-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="knl-unit-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="knl-tariff-all" aria-labelledby="knl-tariff-all-tab"><?php echo knl_mk_scorers_table(knl_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="knl-tariff-lg<?php echo (int) $id; ?>" aria-labelledby="knl-tariff-lg<?php echo (int) $id; ?>-tab" hidden><?php echo knl_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo knl_intro('scorers'); ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
