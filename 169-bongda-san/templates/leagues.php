<?php
defined('ABSPATH') || exit;
$ctx = bzsa_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bzsa-envelope">
    <?php echo bzsa_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bzsa_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bzsa-block"><?php echo bzsa_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bzsa-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bzsa_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bzsa-tourneycard" href="<?php echo esc_url(bzsa_league_url($f)); ?>">
                    <?php echo bzsa_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bzsa_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
