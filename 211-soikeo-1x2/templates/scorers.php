<?php
defined('ABSPATH') || exit;
$ctx = skmw_ctx();
get_header();
?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top(array(array(SKMW_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], skmw_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(skmw_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="skmw-frame" data-tabs>
            <div class="skmw-tabstack" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="skmw-quotes-all-tab" aria-controls="skmw-quotes-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="skmw-quotes-lg<?php echo (int) $id; ?>-tab" aria-controls="skmw-quotes-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="skmw-frame-memo">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="skmw-quotes-all" aria-labelledby="skmw-quotes-all-tab"><?php echo skmw_mk_scorers_table(skmw_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="skmw-quotes-lg<?php echo (int) $id; ?>" aria-labelledby="skmw-quotes-lg<?php echo (int) $id; ?>-tab" hidden><?php echo skmw_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo skmw_intro('scorers'); ?>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
