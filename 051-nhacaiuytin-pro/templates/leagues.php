<?php
defined('ABSPATH') || exit;
$ctx = ncp_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="ncp-casing">
    <?php echo ncp_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . ncp_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="ncp-pane"><?php echo ncp_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="ncp-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (ncp_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="ncp-compcard" href="<?php echo esc_url(ncp_league_url($f)); ?>">
                    <?php echo ncp_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo ncp_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
