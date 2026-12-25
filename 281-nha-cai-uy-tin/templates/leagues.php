<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="nct-envelope">
    <?php echo nct_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . nct_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="nct-module"><?php echo nct_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="nct-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (nct_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="nct-leaguetile" href="<?php echo esc_url(nct_league_url($f)); ?>">
                    <?php echo nct_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo nct_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
