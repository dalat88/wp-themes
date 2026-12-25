<?php
defined('ABSPATH') || exit;
$blu_link = ($args['link'] ?? 'league') === 'standings' ? 'blu_standings_url' : 'blu_league_url';
$blu_groups = blu_by_country($args['leagues'] ?? array());
if (!$blu_groups) {
    return;
}
?>
<section class="blu-module blu-countries" data-directory>
    <header class="blu-module-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="blu-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo blu_icon('search'); ?>
            <input type="search" id="blu-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="blu-module-inner blu-countries-groups">
        <?php foreach ($blu_groups as $g) : ?>
            <details class="blu-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo blu_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($blu_link($l)); ?>"><?php echo blu_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="blu-countries-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="blu-countrybox" data-cpop aria-labelledby="blu-ctrypop-title">
        <header class="blu-countrybox-frontline">
            <span class="blu-countrybox-flagpic" data-cpop-flag></span>
            <div><h3 id="blu-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="blu-countrybox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="blu-countrybox-roster" data-cpop-list></ul>
    </dialog>
</section>
