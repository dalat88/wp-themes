<?php
defined('ABSPATH') || exit;
$tlk_link = ($args['link'] ?? 'league') === 'standings' ? 'tlk_standings_url' : 'tlk_league_url';
$tlk_groups = tlk_by_country($args['leagues'] ?? array());
if (!$tlk_groups) {
    return;
}
?>
<section class="tlk-tray tlk-lands" data-directory>
    <header class="tlk-tray-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="tlk-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo tlk_icon('search'); ?>
            <input type="search" id="tlk-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="tlk-tray-middle tlk-lands-groups">
        <?php foreach ($tlk_groups as $g) : ?>
            <details class="tlk-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo tlk_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($tlk_link($l)); ?>"><?php echo tlk_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="tlk-lands-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="tlk-landpop" data-cpop aria-labelledby="tlk-ctrypop-title">
        <header class="tlk-landpop-masthead">
            <span class="tlk-landpop-ensign" data-cpop-flag></span>
            <div><h3 id="tlk-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="tlk-landpop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="tlk-landpop-items" data-cpop-list></ul>
    </dialog>
</section>
