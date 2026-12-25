<?php
defined('ABSPATH') || exit;
$ctx = utou_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="utou-outer">
    <?php echo utou_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . utou_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="utou-module"><?php echo utou_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="utou-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (utou_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="utou-tourneycard" href="<?php echo esc_url(utou_league_url($f)); ?>">
                    <?php echo utou_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo utou_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
