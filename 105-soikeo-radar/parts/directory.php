<?php
defined('ABSPATH') || exit;
$skra_link = ($args['link'] ?? 'league') === 'standings' ? 'skra_standings_url' : 'skra_league_url';
$skra_groups = skra_by_country($args['leagues'] ?? array());
if (!$skra_groups) {
    return;
}
?>
<section class="skra-tray skra-worldlist" data-directory>
    <header class="skra-tray-upperbar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skra-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skra_icon('search'); ?>
            <input type="search" id="skra-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skra-tray-bulk skra-worldlist-groups">
        <?php foreach ($skra_groups as $g) : ?>
            <details class="skra-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skra_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skra_link($l)); ?>"><?php echo skra_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skra-worldlist-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skra-countrybox" data-cpop aria-labelledby="skra-ctrypop-title">
        <header class="skra-countrybox-upperbar">
            <span class="skra-countrybox-standard" data-cpop-flag></span>
            <div><h3 id="skra-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skra-countrybox-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skra-countrybox-stack" data-cpop-list></ul>
    </dialog>
</section>
