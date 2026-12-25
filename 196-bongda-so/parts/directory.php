<?php
defined('ABSPATH') || exit;
$bdso_link = ($args['link'] ?? 'league') === 'standings' ? 'bdso_standings_url' : 'bdso_league_url';
$bdso_groups = bdso_by_country($args['leagues'] ?? array());
if (!$bdso_groups) {
    return;
}
?>
<section class="bdso-section bdso-worldmap" data-directory>
    <header class="bdso-section-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdso-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdso_icon('search'); ?>
            <input type="search" id="bdso-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdso-section-content bdso-worldmap-groups">
        <?php foreach ($bdso_groups as $g) : ?>
            <details class="bdso-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdso_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdso_link($l)); ?>"><?php echo bdso_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdso-worldmap-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdso-landpop" data-cpop aria-labelledby="bdso-ctrypop-title">
        <header class="bdso-landpop-frontline">
            <span class="bdso-landpop-standard" data-cpop-flag></span>
            <div><h3 id="bdso-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdso-landpop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdso-landpop-roster" data-cpop-list></ul>
    </dialog>
</section>
