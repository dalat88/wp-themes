<?php
defined('ABSPATH') || exit;
$skmw_link = ($args['link'] ?? 'league') === 'standings' ? 'skmw_standings_url' : 'skmw_league_url';
$skmw_groups = skmw_by_country($args['leagues'] ?? array());
if (!$skmw_groups) {
    return;
}
?>
<section class="skmw-frame skmw-worldmap" data-directory>
    <header class="skmw-frame-toprow">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skmw-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skmw_icon('search'); ?>
            <input type="search" id="skmw-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skmw-frame-middle skmw-worldmap-groups">
        <?php foreach ($skmw_groups as $g) : ?>
            <details class="skmw-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skmw_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skmw_link($l)); ?>"><?php echo skmw_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skmw-worldmap-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skmw-countrybox" data-cpop aria-labelledby="skmw-ctrypop-title">
        <header class="skmw-countrybox-toprow">
            <span class="skmw-countrybox-ensign" data-cpop-flag></span>
            <div><h3 id="skmw-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skmw-countrybox-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skmw-countrybox-stack" data-cpop-list></ul>
    </dialog>
</section>
