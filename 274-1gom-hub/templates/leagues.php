<?php
defined('ABSPATH') || exit;
$ctx = gohu_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="gohu-casing">
    <?php echo gohu_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . gohu_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="gohu-unit"><?php echo gohu_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="gohu-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (gohu_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="gohu-leaguetile" href="<?php echo esc_url(gohu_league_url($f)); ?>">
                    <?php echo gohu_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo gohu_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
