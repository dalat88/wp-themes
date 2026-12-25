<?php
defined('ABSPATH') || exit;
$ctx = kzho_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kzho-container">
    <?php echo kzho_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kzho_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kzho-pane"><?php echo kzho_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kzho-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kzho_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kzho-tourneycard" href="<?php echo esc_url(kzho_league_url($f)); ?>">
                    <?php echo kzho_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kzho_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
