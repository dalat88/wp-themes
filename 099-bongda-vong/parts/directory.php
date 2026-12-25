<?php
defined('ABSPATH') || exit;
$bzvo_link = ($args['link'] ?? 'league') === 'standings' ? 'bzvo_standings_url' : 'bzvo_league_url';
$bzvo_groups = bzvo_by_country($args['leagues'] ?? array());
if (!$bzvo_groups) {
    return;
}
?>
<section class="bzvo-sheet bzvo-countries" data-directory>
    <header class="bzvo-sheet-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bzvo-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bzvo_icon('search'); ?>
            <input type="search" id="bzvo-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bzvo-sheet-inner bzvo-countries-groups">
        <?php foreach ($bzvo_groups as $g) : ?>
            <details class="bzvo-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bzvo_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bzvo_link($l)); ?>"><?php echo bzvo_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bzvo-countries-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bzvo-landpop" data-cpop aria-labelledby="bzvo-ctrypop-title">
        <header class="bzvo-landpop-lintel">
            <span class="bzvo-landpop-standard" data-cpop-flag></span>
            <div><h3 id="bzvo-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bzvo-landpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bzvo-landpop-series" data-cpop-list></ul>
    </dialog>
</section>
