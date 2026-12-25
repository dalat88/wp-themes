<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="skra-outer">
    <?php echo skra_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . skra_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="skra-tray"><?php echo skra_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="skra-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (skra_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="skra-divisioncard" href="<?php echo esc_url(skra_league_url($f)); ?>">
                    <?php echo skra_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo skra_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
