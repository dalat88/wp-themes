<?php
defined('ABSPATH') || exit;
$ctx = bdso_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bdso-envelope">
    <?php echo bdso_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bdso_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bdso-section"><?php echo bdso_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bdso-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bdso_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bdso-leaguetile" href="<?php echo esc_url(bdso_league_url($f)); ?>">
                    <?php echo bdso_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bdso_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
