<?php
defined('ABSPATH') || exit;
$kna_link = ($args['link'] ?? 'league') === 'standings' ? 'kna_standings_url' : 'kna_league_url';
$kna_groups = kna_by_country($args['leagues'] ?? array());
if (!$kna_groups) {
    return;
}
?>
<section class="kna-sheet kna-nations" data-directory>
    <header class="kna-sheet-titlebar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kna-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kna_icon('search'); ?>
            <input type="search" id="kna-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kna-sheet-bulk kna-nations-groups">
        <?php foreach ($kna_groups as $g) : ?>
            <details class="kna-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kna_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kna_link($l)); ?>"><?php echo kna_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kna-nations-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kna-landpop" data-cpop aria-labelledby="kna-ctrypop-title">
        <header class="kna-landpop-titlebar">
            <span class="kna-landpop-ensign" data-cpop-flag></span>
            <div><h3 id="kna-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kna-landpop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kna-landpop-stack" data-cpop-list></ul>
    </dialog>
</section>
