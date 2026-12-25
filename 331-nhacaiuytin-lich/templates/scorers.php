<?php
defined('ABSPATH') || exit;
$ctx = utli_ctx();
get_header();
?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top(array(array(UTLI_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], utli_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(utli_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="utli-slab" data-tabs>
            <div class="utli-tabstack" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="utli-exchange-all-tab" aria-controls="utli-exchange-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="utli-exchange-lg<?php echo (int) $id; ?>-tab" aria-controls="utli-exchange-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="utli-slab-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="utli-exchange-all" aria-labelledby="utli-exchange-all-tab"><?php echo utli_mk_scorers_table(utli_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="utli-exchange-lg<?php echo (int) $id; ?>" aria-labelledby="utli-exchange-lg<?php echo (int) $id; ?>-tab" hidden><?php echo utli_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo utli_intro('scorers'); ?>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
