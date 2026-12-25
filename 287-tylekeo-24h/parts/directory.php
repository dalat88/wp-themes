<?php
defined('ABSPATH') || exit;
$tlh_link = ($args['link'] ?? 'league') === 'standings' ? 'tlh_standings_url' : 'tlh_league_url';
$tlh_groups = tlh_by_country($args['leagues'] ?? array());
if (!$tlh_groups) {
    return;
}
?>
<section class="tlh-section tlh-globe" data-directory>
    <header class="tlh-section-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="tlh-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo tlh_icon('search'); ?>
            <input type="search" id="tlh-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="tlh-section-core tlh-globe-groups">
        <?php foreach ($tlh_groups as $g) : ?>
            <details class="tlh-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo tlh_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($tlh_link($l)); ?>"><?php echo tlh_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="tlh-globe-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="tlh-landpop" data-cpop aria-labelledby="tlh-ctrypop-title">
        <header class="tlh-landpop-masthead">
            <span class="tlh-landpop-flagpic" data-cpop-flag></span>
            <div><h3 id="tlh-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="tlh-landpop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="tlh-landpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
