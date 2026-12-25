<?php
defined('ABSPATH') || exit;
$ctx = kbl_ctx();
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(array(array(KBL_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], kbl_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(kbl_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="kbl-tray" data-tabs>
            <div class="kbl-tabstack" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="kbl-exchange-all-tab" aria-controls="kbl-exchange-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="kbl-exchange-lg<?php echo (int) $id; ?>-tab" aria-controls="kbl-exchange-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="kbl-tray-annotation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="kbl-exchange-all" aria-labelledby="kbl-exchange-all-tab"><?php echo kbl_mk_scorers_table(kbl_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="kbl-exchange-lg<?php echo (int) $id; ?>" aria-labelledby="kbl-exchange-lg<?php echo (int) $id; ?>-tab" hidden><?php echo kbl_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo kbl_intro('scorers'); ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
