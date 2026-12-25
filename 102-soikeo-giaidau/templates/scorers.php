<?php
defined('ABSPATH') || exit;
$ctx = skgd_ctx();
get_header();
?>
<div class="skgd-shellbox skgd-lattice">
    <div class="skgd-flow">
        <?php echo skgd_page_top(array(array(SKGD_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skgd_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skgd_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skgd-tray" data-tabs>
            <div class="skgd-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skgd-figures-all-tab" aria-controls="skgd-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skgd-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="skgd-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skgd-tray-remark">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skgd-figures-all" aria-labelledby="skgd-figures-all-tab"><?php echo skgd_mk_scorers_table(skgd_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skgd-figures-lg<?php echo (int) $id; ?>" aria-labelledby="skgd-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skgd_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skgd_intro('scorers'); ?>
    </div>
    <aside class="skgd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
