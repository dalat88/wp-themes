<?php
defined('ABSPATH') || exit;
$bznh_link = ($args['link'] ?? 'league') === 'standings' ? 'bznh_standings_url' : 'bznh_league_url';
$bznh_groups = bznh_by_country($args['leagues'] ?? array());
if (!$bznh_groups) {
    return;
}
?>
<section class="bznh-section bznh-countries" data-directory>
    <header class="bznh-section-topline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bznh-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bznh_icon('search'); ?>
            <input type="search" id="bznh-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bznh-section-content bznh-countries-groups">
        <?php foreach ($bznh_groups as $g) : ?>
            <details class="bznh-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bznh_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bznh_link($l)); ?>"><?php echo bznh_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bznh-countries-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bznh-landpop" data-cpop aria-labelledby="bznh-ctrypop-title">
        <header class="bznh-landpop-topline">
            <span class="bznh-landpop-flagpic" data-cpop-flag></span>
            <div><h3 id="bznh-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bznh-landpop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bznh-landpop-series" data-cpop-list></ul>
    </dialog>
</section>
