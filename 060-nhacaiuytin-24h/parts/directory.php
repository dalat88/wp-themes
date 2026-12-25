<?php
defined('ABSPATH') || exit;
$nch_link = ($args['link'] ?? 'league') === 'standings' ? 'nch_standings_url' : 'nch_league_url';
$nch_groups = nch_by_country($args['leagues'] ?? array());
if (!$nch_groups) {
    return;
}
?>
<section class="nch-sheet nch-lands" data-directory>
    <header class="nch-sheet-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="nch-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo nch_icon('search'); ?>
            <input type="search" id="nch-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="nch-sheet-core nch-lands-groups">
        <?php foreach ($nch_groups as $g) : ?>
            <details class="nch-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo nch_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($nch_link($l)); ?>"><?php echo nch_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="nch-lands-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="nch-landpop" data-cpop aria-labelledby="nch-ctrypop-title">
        <header class="nch-landpop-lintel">
            <span class="nch-landpop-flagpic" data-cpop-flag></span>
            <div><h3 id="nch-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="nch-landpop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="nch-landpop-roster" data-cpop-list></ul>
    </dialog>
</section>
