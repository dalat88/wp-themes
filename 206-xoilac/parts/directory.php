<?php
defined('ABSPATH') || exit;
$xlc_link = ($args['link'] ?? 'league') === 'standings' ? 'xlc_standings_url' : 'xlc_league_url';
$xlc_groups = xlc_by_country($args['leagues'] ?? array());
if (!$xlc_groups) {
    return;
}
?>
<section class="xlc-compartment xlc-worldmap" data-directory>
    <header class="xlc-compartment-caption">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="xlc-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo xlc_icon('search'); ?>
            <input type="search" id="xlc-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="xlc-compartment-bulk xlc-worldmap-groups">
        <?php foreach ($xlc_groups as $g) : ?>
            <details class="xlc-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo xlc_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($xlc_link($l)); ?>"><?php echo xlc_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="xlc-worldmap-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="xlc-landpop" data-cpop aria-labelledby="xlc-ctrypop-title">
        <header class="xlc-landpop-caption">
            <span class="xlc-landpop-ensign" data-cpop-flag></span>
            <div><h3 id="xlc-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="xlc-landpop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="xlc-landpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
