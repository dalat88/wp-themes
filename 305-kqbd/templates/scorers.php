<?php
defined('ABSPATH') || exit;
$ctx = kqb_ctx();
get_header();
?>
<div class="kqb-shellbox kqb-lattice">
    <div class="kqb-roll">
        <?php echo kqb_page_top(array(array(KQB_SEO_PAGES['scorers']['label'])), $ctx['h1'] ?? $ctx['title'], kqb_seo_text('scorers', 'short')); ?>
        <?php $seasons = array_filter(kqb_mk_season(), fn ($s) => (bool) $s['scorers']); ?>
        <section class="kqb-shelf" data-tabs>
            <div class="kqb-tabbox" role="tablist" aria-label="Giải đấu">
                <button type="button" role="tab" id="kqb-figures-all-tab" aria-controls="kqb-figures-all" aria-selected="true">Tất cả</button>
                <?php foreach ($seasons as $id => $s) : ?>
                    <button type="button" role="tab" id="kqb-figures-lg<?php echo (int) $id; ?>-tab" aria-controls="kqb-figures-lg<?php echo (int) $id; ?>" aria-selected="false" tabindex="-1"><?php echo esc_html($s['league']['short']); ?></button>
                <?php endforeach; ?>
            </div>
            <p class="kqb-shelf-footnote">Cột Trận là số trận nguồn đã chốt cho cầu thủ, có thể ít hơn số trận đội đã đá.</p>
            <div role="tabpanel" id="kqb-figures-all" aria-labelledby="kqb-figures-all-tab"><?php echo kqb_mk_scorers_table(kqb_mk_top_scorers(40), true); ?></div>
            <?php foreach ($seasons as $id => $s) : ?>
                <div role="tabpanel" id="kqb-figures-lg<?php echo (int) $id; ?>" aria-labelledby="kqb-figures-lg<?php echo (int) $id; ?>-tab" hidden><?php echo kqb_mk_scorers_table($s['scorers']); ?></div>
            <?php endforeach; ?>
        </section>
        <?php echo kqb_intro('scorers'); ?>
    </div>
    <aside class="kqb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
