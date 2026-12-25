<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
get_header();
?>
<div class="tyl-container tyl-gridbox">
    <div class="tyl-flow">
        <?php echo tyl_page_top(array(array(TYL_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], tyl_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(tyl_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="tyl-frame" data-tabs>
            <div class="tyl-tabkit" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="tyl-bazaar-all-tab" aria-controls="tyl-bazaar-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="tyl-bazaar-lg<?php echo (int) $id; ?>-tab" aria-controls="tyl-bazaar-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="tyl-frame-sidenote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="tyl-bazaar-all" aria-labelledby="tyl-bazaar-all-tab"><?php echo tyl_mk_scorers_table(tyl_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="tyl-bazaar-lg<?php echo (int) $id; ?>" aria-labelledby="tyl-bazaar-lg<?php echo (int) $id; ?>-tab" hidden><?php echo tyl_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo tyl_intro('scorers'); ?>
    </div>
    <aside class="tyl-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
