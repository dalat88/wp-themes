<?php
defined('ABSPATH') || exit;
$skdc_link = ($args['link'] ?? 'league') === 'standings' ? 'skdc_standings_url' : 'skdc_league_url';
$skdc_groups = skdc_by_country($args['leagues'] ?? array());
if (!$skdc_groups) {
    return;
}
?>
<section class="skdc-compartment skdc-lands" data-directory>
    <header class="skdc-compartment-upperbar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skdc-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skdc_icon('search'); ?>
            <input type="search" id="skdc-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skdc-compartment-bulk skdc-lands-groups">
        <?php foreach ($skdc_groups as $g) : ?>
            <details class="skdc-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skdc_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skdc_link($l)); ?>"><?php echo skdc_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skdc-lands-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skdc-landpop" data-cpop aria-labelledby="skdc-ctrypop-title">
        <header class="skdc-landpop-upperbar">
            <span class="skdc-landpop-standard" data-cpop-flag></span>
            <div><h3 id="skdc-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skdc-landpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skdc-landpop-items" data-cpop-list></ul>
    </dialog>
</section>
