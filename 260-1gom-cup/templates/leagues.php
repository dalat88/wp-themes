<?php
defined('ABSPATH') || exit;
$ctx = gocu_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="gocu-envelope">
    <?php echo gocu_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . gocu_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="gocu-block"><?php echo gocu_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="gocu-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (gocu_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="gocu-cupcard" href="<?php echo esc_url(gocu_league_url($f)); ?>">
                    <?php echo gocu_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo gocu_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
