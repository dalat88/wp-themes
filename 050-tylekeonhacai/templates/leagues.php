<?php
defined('ABSPATH') || exit;
$ctx = tln_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="tln-outer">
    <?php echo tln_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . tln_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="tln-tray"><?php echo tln_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="tln-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (tln_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="tln-leaguetile" href="<?php echo esc_url(tln_league_url($f)); ?>">
                    <?php echo tln_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo tln_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
