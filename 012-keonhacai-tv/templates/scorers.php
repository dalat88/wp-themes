<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(array(array(KNT_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], knt_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(knt_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="knt-bay" data-tabs>
            <div class="knt-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="knt-tariff-all-tab" aria-controls="knt-tariff-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="knt-tariff-lg<?php echo (int) $id; ?>-tab" aria-controls="knt-tariff-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="knt-bay-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="knt-tariff-all" aria-labelledby="knt-tariff-all-tab"><?php echo knt_mk_scorers_table(knt_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="knt-tariff-lg<?php echo (int) $id; ?>" aria-labelledby="knt-tariff-lg<?php echo (int) $id; ?>-tab" hidden><?php echo knt_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo knt_intro('scorers'); ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
