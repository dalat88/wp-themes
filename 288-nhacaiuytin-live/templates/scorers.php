<?php
defined('ABSPATH') || exit;
$ctx = utlv_ctx();
get_header();
?>
<div class="utlv-container utlv-mosaic">
    <div class="utlv-flow">
        <?php echo utlv_page_top(array(array(UTLV_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], utlv_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(utlv_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="utlv-unit" data-tabs>
            <div class="utlv-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="utlv-bazaar-all-tab" aria-controls="utlv-bazaar-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="utlv-bazaar-lg<?php echo (int) $id; ?>-tab" aria-controls="utlv-bazaar-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="utlv-unit-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="utlv-bazaar-all" aria-labelledby="utlv-bazaar-all-tab"><?php echo utlv_mk_scorers_table(utlv_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="utlv-bazaar-lg<?php echo (int) $id; ?>" aria-labelledby="utlv-bazaar-lg<?php echo (int) $id; ?>-tab" hidden><?php echo utlv_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo utlv_intro('scorers'); ?>
    </div>
    <aside class="utlv-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
