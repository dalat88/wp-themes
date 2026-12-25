<?php
defined('ABSPATH') || exit;
$ctx = kql_ctx();
get_header();
?>
<div class="kql-envelope kql-lattice">
    <div class="kql-channel">
        <?php echo kql_page_top(array(array(KQL_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], kql_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(kql_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="kql-slab" data-tabs>
            <div class="kql-tabgroup" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="kql-bazaar-all-tab" aria-controls="kql-bazaar-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="kql-bazaar-lg<?php echo (int) $id; ?>-tab" aria-controls="kql-bazaar-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="kql-slab-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="kql-bazaar-all" aria-labelledby="kql-bazaar-all-tab"><?php echo kql_mk_scorers_table(kql_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="kql-bazaar-lg<?php echo (int) $id; ?>" aria-labelledby="kql-bazaar-lg<?php echo (int) $id; ?>-tab" hidden><?php echo kql_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo kql_intro('scorers'); ?>
    </div>
    <aside class="kql-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
