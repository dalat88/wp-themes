<?php
defined('ABSPATH') || exit;
$knmw_link = ($args['link'] ?? 'league') === 'standings' ? 'knmw_standings_url' : 'knmw_league_url';
$knmw_groups = knmw_by_country($args['leagues'] ?? array());
if (!$knmw_groups) {
    return;
}
?>
<section class="knmw-slab knmw-worldlist" data-directory>
    <header class="knmw-slab-titlebar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knmw-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knmw_icon('search'); ?>
            <input type="search" id="knmw-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knmw-slab-middle knmw-worldlist-groups">
        <?php foreach ($knmw_groups as $g) : ?>
            <details class="knmw-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knmw_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knmw_link($l)); ?>"><?php echo knmw_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knmw-worldlist-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knmw-landpop" data-cpop aria-labelledby="knmw-ctrypop-title">
        <header class="knmw-landpop-titlebar">
            <span class="knmw-landpop-pennant" data-cpop-flag></span>
            <div><h3 id="knmw-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knmw-landpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knmw-landpop-roster" data-cpop-list></ul>
    </dialog>
</section>
