<?php
defined('ABSPATH') || exit;
$ctx = ccp_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="ccp-container">
    <?php echo ccp_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . ccp_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="ccp-tray"><?php echo ccp_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="ccp-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (ccp_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="ccp-leaguebox" href="<?php echo esc_url(ccp_league_url($f)); ?>">
                    <?php echo ccp_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo ccp_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
