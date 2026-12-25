<?php
defined('ABSPATH') || exit;
$ctx = skn_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="skn-envelope">
    <?php echo skn_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . skn_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="skn-module"><?php echo skn_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="skn-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (skn_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="skn-cupcard" href="<?php echo esc_url(skn_league_url($f)); ?>">
                    <?php echo skn_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo skn_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
