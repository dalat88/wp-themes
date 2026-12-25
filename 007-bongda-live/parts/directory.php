<?php
defined('ABSPATH') || exit;
$bdlv_link = ($args['link'] ?? 'league') === 'standings' ? 'bdlv_standings_url' : 'bdlv_league_url';
$bdlv_groups = bdlv_by_country($args['leagues'] ?? array());
if (!$bdlv_groups) {
    return;
}
?>
<section class="bdlv-tray bdlv-worldlist" data-directory>
    <header class="bdlv-tray-header">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdlv-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdlv_icon('search'); ?>
            <input type="search" id="bdlv-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdlv-tray-middle bdlv-worldlist-groups">
        <?php foreach ($bdlv_groups as $g) : ?>
            <details class="bdlv-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdlv_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdlv_link($l)); ?>"><?php echo bdlv_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdlv-worldlist-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdlv-landpop" data-cpop aria-labelledby="bdlv-ctrypop-title">
        <header class="bdlv-landpop-header">
            <span class="bdlv-landpop-standard" data-cpop-flag></span>
            <div><h3 id="bdlv-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdlv-landpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdlv-landpop-series" data-cpop-list></ul>
    </dialog>
</section>
