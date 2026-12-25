<?php
defined('ABSPATH') || exit;
$kbo_link = ($args['link'] ?? 'league') === 'standings' ? 'kbo_standings_url' : 'kbo_league_url';
$kbo_groups = kbo_by_country($args['leagues'] ?? array());
if (!$kbo_groups) {
    return;
}
?>
<section class="kbo-module kbo-countries" data-directory>
    <header class="kbo-module-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kbo-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kbo_icon('search'); ?>
            <input type="search" id="kbo-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kbo-module-core kbo-countries-groups">
        <?php foreach ($kbo_groups as $g) : ?>
            <details class="kbo-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kbo_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kbo_link($l)); ?>"><?php echo kbo_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kbo-countries-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kbo-landpop" data-cpop aria-labelledby="kbo-ctrypop-title">
        <header class="kbo-landpop-masthead">
            <span class="kbo-landpop-standard" data-cpop-flag></span>
            <div><h3 id="kbo-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kbo-landpop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kbo-landpop-catalog" data-cpop-list></ul>
    </dialog>
</section>
