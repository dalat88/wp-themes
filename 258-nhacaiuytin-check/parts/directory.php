<?php
defined('ABSPATH') || exit;
$ncc_link = ($args['link'] ?? 'league') === 'standings' ? 'ncc_standings_url' : 'ncc_league_url';
$ncc_groups = ncc_by_country($args['leagues'] ?? array());
if (!$ncc_groups) {
    return;
}
?>
<section class="ncc-block ncc-globe" data-directory>
    <header class="ncc-block-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="ncc-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo ncc_icon('search'); ?>
            <input type="search" id="ncc-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="ncc-block-content ncc-globe-groups">
        <?php foreach ($ncc_groups as $g) : ?>
            <details class="ncc-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo ncc_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($ncc_link($l)); ?>"><?php echo ncc_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="ncc-globe-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="ncc-landpop" data-cpop aria-labelledby="ncc-ctrypop-title">
        <header class="ncc-landpop-heading">
            <span class="ncc-landpop-flagpic" data-cpop-flag></span>
            <div><h3 id="ncc-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="ncc-landpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="ncc-landpop-items" data-cpop-list></ul>
    </dialog>
</section>
