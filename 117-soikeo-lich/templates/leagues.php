<?php
defined('ABSPATH') || exit;
$ctx = skli_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="skli-envelope">
    <?php echo skli_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . skli_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="skli-tray"><?php echo skli_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="skli-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (skli_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="skli-cupcard" href="<?php echo esc_url(skli_league_url($f)); ?>">
                    <?php echo skli_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo skli_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
