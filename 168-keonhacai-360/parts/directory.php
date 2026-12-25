<?php
defined('ABSPATH') || exit;
$knts_link = ($args['link'] ?? 'league') === 'standings' ? 'knts_standings_url' : 'knts_league_url';
$knts_groups = knts_by_country($args['leagues'] ?? array());
if (!$knts_groups) {
    return;
}
?>
<section class="knts-shelf knts-lands" data-directory>
    <header class="knts-shelf-toprow">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knts-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knts_icon('search'); ?>
            <input type="search" id="knts-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knts-shelf-content knts-lands-groups">
        <?php foreach ($knts_groups as $g) : ?>
            <details class="knts-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knts_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knts_link($l)); ?>"><?php echo knts_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knts-lands-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knts-landpop" data-cpop aria-labelledby="knts-ctrypop-title">
        <header class="knts-landpop-toprow">
            <span class="knts-landpop-ensign" data-cpop-flag></span>
            <div><h3 id="knts-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knts-landpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knts-landpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
