<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="tsk-outer">
    <?php echo tsk_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . tsk_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="tsk-bay"><?php echo tsk_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="tsk-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (tsk_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="tsk-leaguebox" href="<?php echo esc_url(tsk_league_url($f)); ?>">
                    <?php echo tsk_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo tsk_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
