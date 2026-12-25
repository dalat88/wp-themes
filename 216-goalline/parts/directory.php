<?php
defined('ABSPATH') || exit;
$gl_link = ($args['link'] ?? 'league') === 'standings' ? 'gl_standings_url' : 'gl_league_url';
$gl_groups = gl_by_country($args['leagues'] ?? array());
if (!$gl_groups) {
    return;
}
?>
<section class="gl-module gl-globe" data-directory>
    <header class="gl-module-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="gl-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo gl_icon('search'); ?>
            <input type="search" id="gl-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="gl-module-bulk gl-globe-groups">
        <?php foreach ($gl_groups as $g) : ?>
            <details class="gl-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo gl_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($gl_link($l)); ?>"><?php echo gl_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="gl-globe-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="gl-areapop" data-cpop aria-labelledby="gl-ctrypop-title">
        <header class="gl-areapop-frontline">
            <span class="gl-areapop-ensign" data-cpop-flag></span>
            <div><h3 id="gl-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="gl-areapop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="gl-areapop-lineup" data-cpop-list></ul>
    </dialog>
</section>
