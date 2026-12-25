<?php
defined('ABSPATH') || exit;
$sklv_link = ($args['link'] ?? 'league') === 'standings' ? 'sklv_standings_url' : 'sklv_league_url';
$sklv_groups = sklv_by_country($args['leagues'] ?? array());
if (!$sklv_groups) {
    return;
}
?>
<section class="sklv-block sklv-worldmap" data-directory>
    <header class="sklv-block-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="sklv-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo sklv_icon('search'); ?>
            <input type="search" id="sklv-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="sklv-block-middle sklv-worldmap-groups">
        <?php foreach ($sklv_groups as $g) : ?>
            <details class="sklv-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo sklv_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($sklv_link($l)); ?>"><?php echo sklv_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="sklv-worldmap-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="sklv-landpop" data-cpop aria-labelledby="sklv-ctrypop-title">
        <header class="sklv-landpop-crown">
            <span class="sklv-landpop-flagpic" data-cpop-flag></span>
            <div><h3 id="sklv-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="sklv-landpop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="sklv-landpop-roster" data-cpop-list></ul>
    </dialog>
</section>
