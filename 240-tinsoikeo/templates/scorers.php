<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top(array(array(TSK_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], tsk_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(tsk_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="tsk-bay" data-tabs>
            <div class="tsk-tablist" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="tsk-pricelist-all-tab" aria-controls="tsk-pricelist-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="tsk-pricelist-lg<?php echo (int) $id; ?>-tab" aria-controls="tsk-pricelist-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="tsk-bay-sidenote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="tsk-pricelist-all" aria-labelledby="tsk-pricelist-all-tab"><?php echo tsk_mk_scorers_table(tsk_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="tsk-pricelist-lg<?php echo (int) $id; ?>" aria-labelledby="tsk-pricelist-lg<?php echo (int) $id; ?>-tab" hidden><?php echo tsk_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo tsk_intro('scorers'); ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
