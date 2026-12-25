<?php
defined('ABSPATH') || exit;
$bzde_link = ($args['link'] ?? 'league') === 'standings' ? 'bzde_standings_url' : 'bzde_league_url';
$bzde_groups = bzde_by_country($args['leagues'] ?? array());
if (!$bzde_groups) {
    return;
}
?>
<section class="bzde-compartment bzde-lands" data-directory>
    <header class="bzde-compartment-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bzde-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bzde_icon('search'); ?>
            <input type="search" id="bzde-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bzde-compartment-core bzde-lands-groups">
        <?php foreach ($bzde_groups as $g) : ?>
            <details class="bzde-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bzde_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bzde_link($l)); ?>"><?php echo bzde_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bzde-lands-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bzde-landpop" data-cpop aria-labelledby="bzde-ctrypop-title">
        <header class="bzde-landpop-frontline">
            <span class="bzde-landpop-flagpic" data-cpop-flag></span>
            <div><h3 id="bzde-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bzde-landpop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bzde-landpop-series" data-cpop-list></ul>
    </dialog>
</section>
