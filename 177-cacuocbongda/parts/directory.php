<?php
defined('ABSPATH') || exit;
$ccb_link = ($args['link'] ?? 'league') === 'standings' ? 'ccb_standings_url' : 'ccb_league_url';
$ccb_groups = ccb_by_country($args['leagues'] ?? array());
if (!$ccb_groups) {
    return;
}
?>
<section class="ccb-pane ccb-countries" data-directory>
    <header class="ccb-pane-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="ccb-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo ccb_icon('search'); ?>
            <input type="search" id="ccb-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="ccb-pane-bulk ccb-countries-groups">
        <?php foreach ($ccb_groups as $g) : ?>
            <details class="ccb-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo ccb_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($ccb_link($l)); ?>"><?php echo ccb_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="ccb-countries-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="ccb-landpop" data-cpop aria-labelledby="ccb-ctrypop-title">
        <header class="ccb-landpop-lintel">
            <span class="ccb-landpop-flagpic" data-cpop-flag></span>
            <div><h3 id="ccb-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="ccb-landpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="ccb-landpop-series" data-cpop-list></ul>
    </dialog>
</section>
