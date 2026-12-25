<?php
defined('ABSPATH') || exit;
$ctx = tlh_ctx();
get_header();
?>
<div class="tlh-casing tlh-lattice">
    <div class="tlh-flow">
        <?php echo tlh_page_top(array(array(TLH_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], tlh_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(tlh_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="tlh-section" data-tabs>
            <div class="tlh-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="tlh-tariff-all-tab" aria-controls="tlh-tariff-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="tlh-tariff-lg<?php echo (int) $id; ?>-tab" aria-controls="tlh-tariff-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="tlh-section-remark">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="tlh-tariff-all" aria-labelledby="tlh-tariff-all-tab"><?php echo tlh_mk_scorers_table(tlh_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="tlh-tariff-lg<?php echo (int) $id; ?>" aria-labelledby="tlh-tariff-lg<?php echo (int) $id; ?>-tab" hidden><?php echo tlh_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo tlh_intro('scorers'); ?>
    </div>
    <aside class="tlh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
