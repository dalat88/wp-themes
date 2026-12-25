<?php
defined('ABSPATH') || exit;
$ctx = ncu_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="ncu-shellbox">
    <?php echo ncu_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . ncu_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="ncu-block"><?php echo ncu_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="ncu-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (ncu_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="ncu-leaguebox" href="<?php echo esc_url(ncu_league_url($f)); ?>">
                    <?php echo ncu_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo ncu_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
