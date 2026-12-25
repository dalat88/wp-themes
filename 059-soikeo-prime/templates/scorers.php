<?php
defined('ABSPATH') || exit;
$ctx = skpr_ctx();
get_header();
?>
<div class="skpr-shellbox skpr-layout">
    <div class="skpr-newsline">
        <?php echo skpr_page_top(array(array(SKPR_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skpr_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skpr_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skpr-unit" data-tabs>
            <div class="skpr-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skpr-exchange-all-tab" aria-controls="skpr-exchange-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skpr-exchange-lg<?php echo (int) $id; ?>-tab" aria-controls="skpr-exchange-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skpr-unit-sidenote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skpr-exchange-all" aria-labelledby="skpr-exchange-all-tab"><?php echo skpr_mk_scorers_table(skpr_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skpr-exchange-lg<?php echo (int) $id; ?>" aria-labelledby="skpr-exchange-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skpr_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skpr_intro('scorers'); ?>
    </div>
    <aside class="skpr-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
