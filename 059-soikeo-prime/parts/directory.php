<?php
defined('ABSPATH') || exit;
$skpr_link = ($args['link'] ?? 'league') === 'standings' ? 'skpr_standings_url' : 'skpr_league_url';
$skpr_groups = skpr_by_country($args['leagues'] ?? array());
if (!$skpr_groups) {
    return;
}
?>
<section class="skpr-unit skpr-worldmap" data-directory>
    <header class="skpr-unit-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skpr-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skpr_icon('search'); ?>
            <input type="search" id="skpr-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skpr-unit-content skpr-worldmap-groups">
        <?php foreach ($skpr_groups as $g) : ?>
            <details class="skpr-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skpr_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skpr_link($l)); ?>"><?php echo skpr_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skpr-worldmap-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skpr-countrybox" data-cpop aria-labelledby="skpr-ctrypop-title">
        <header class="skpr-countrybox-frontline">
            <span class="skpr-countrybox-pennant" data-cpop-flag></span>
            <div><h3 id="skpr-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skpr-countrybox-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skpr-countrybox-catalog" data-cpop-list></ul>
    </dialog>
</section>
