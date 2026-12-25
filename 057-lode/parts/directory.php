<?php
defined('ABSPATH') || exit;
$lde_link = ($args['link'] ?? 'league') === 'standings' ? 'lde_standings_url' : 'lde_league_url';
$lde_groups = lde_by_country($args['leagues'] ?? array());
if (!$lde_groups) {
    return;
}
?>
<section class="lde-section lde-countries" data-directory>
    <header class="lde-section-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="lde-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo lde_icon('search'); ?>
            <input type="search" id="lde-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="lde-section-middle lde-countries-groups">
        <?php foreach ($lde_groups as $g) : ?>
            <details class="lde-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo lde_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($lde_link($l)); ?>"><?php echo lde_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="lde-countries-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="lde-landpop" data-cpop aria-labelledby="lde-ctrypop-title">
        <header class="lde-landpop-capline">
            <span class="lde-landpop-ensign" data-cpop-flag></span>
            <div><h3 id="lde-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="lde-landpop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="lde-landpop-roster" data-cpop-list></ul>
    </dialog>
</section>
