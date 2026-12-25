<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="skkq-envelope">
    <?php echo skkq_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . skkq_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="skkq-slab"><?php echo skkq_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="skkq-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (skkq_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="skkq-cupcard" href="<?php echo esc_url(skkq_league_url($f)); ?>">
                    <?php echo skkq_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo skkq_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
