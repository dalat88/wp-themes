<?php
defined('ABSPATH') || exit;
$ctx = kni_ctx();
get_header();
?>
<div class="kni-envelope kni-lattice">
    <div class="kni-roll">
        <?php echo kni_page_top(array(array(KNI_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], kni_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(kni_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="kni-pane" data-tabs>
            <div class="kni-tabgroup" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="kni-tariff-all-tab" aria-controls="kni-tariff-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="kni-tariff-lg<?php echo (int) $id; ?>-tab" aria-controls="kni-tariff-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="kni-pane-remark">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="kni-tariff-all" aria-labelledby="kni-tariff-all-tab"><?php echo kni_mk_scorers_table(kni_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="kni-tariff-lg<?php echo (int) $id; ?>" aria-labelledby="kni-tariff-lg<?php echo (int) $id; ?>-tab" hidden><?php echo kni_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo kni_intro('scorers'); ?>
    </div>
    <aside class="kni-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
