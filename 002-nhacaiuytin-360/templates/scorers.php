<?php
defined('ABSPATH') || exit;
$ctx = utts_ctx();
get_header();
?>
<div class="utts-envelope utts-layout">
    <div class="utts-channel">
        <?php echo utts_page_top(array(array(UTTS_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], utts_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(utts_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="utts-slab" data-tabs>
            <div class="utts-tablist" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="utts-bazaar-all-tab" aria-controls="utts-bazaar-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="utts-bazaar-lg<?php echo (int) $id; ?>-tab" aria-controls="utts-bazaar-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="utts-slab-notation">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="utts-bazaar-all" aria-labelledby="utts-bazaar-all-tab"><?php echo utts_mk_scorers_table(utts_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="utts-bazaar-lg<?php echo (int) $id; ?>" aria-labelledby="utts-bazaar-lg<?php echo (int) $id; ?>-tab" hidden><?php echo utts_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo utts_intro('scorers'); ?>
    </div>
    <aside class="utts-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
