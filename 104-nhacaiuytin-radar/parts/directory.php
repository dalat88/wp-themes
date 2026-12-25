<?php
defined('ABSPATH') || exit;
$utra_link = ($args['link'] ?? 'league') === 'standings' ? 'utra_standings_url' : 'utra_league_url';
$utra_groups = utra_by_country($args['leagues'] ?? array());
if (!$utra_groups) {
    return;
}
?>
<section class="utra-block utra-worldmap" data-directory>
    <header class="utra-block-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="utra-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo utra_icon('search'); ?>
            <input type="search" id="utra-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="utra-block-core utra-worldmap-groups">
        <?php foreach ($utra_groups as $g) : ?>
            <details class="utra-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo utra_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($utra_link($l)); ?>"><?php echo utra_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="utra-worldmap-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="utra-countrybox" data-cpop aria-labelledby="utra-ctrypop-title">
        <header class="utra-countrybox-lintel">
            <span class="utra-countrybox-ensign" data-cpop-flag></span>
            <div><h3 id="utra-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="utra-countrybox-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="utra-countrybox-catalog" data-cpop-list></ul>
    </dialog>
</section>
