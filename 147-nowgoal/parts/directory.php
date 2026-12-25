<?php
defined('ABSPATH') || exit;
$nwg_link = ($args['link'] ?? 'league') === 'standings' ? 'nwg_standings_url' : 'nwg_league_url';
$nwg_groups = nwg_by_country($args['leagues'] ?? array());
if (!$nwg_groups) {
    return;
}
?>
<section class="nwg-shelf nwg-lands" data-directory>
    <header class="nwg-shelf-upperbar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="nwg-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo nwg_icon('search'); ?>
            <input type="search" id="nwg-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="nwg-shelf-middle nwg-lands-groups">
        <?php foreach ($nwg_groups as $g) : ?>
            <details class="nwg-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo nwg_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($nwg_link($l)); ?>"><?php echo nwg_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="nwg-lands-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="nwg-regionpop" data-cpop aria-labelledby="nwg-ctrypop-title">
        <header class="nwg-regionpop-upperbar">
            <span class="nwg-regionpop-ensign" data-cpop-flag></span>
            <div><h3 id="nwg-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="nwg-regionpop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="nwg-regionpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
