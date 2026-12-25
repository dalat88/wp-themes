<?php
defined('ABSPATH') || exit;
$ps_link = ($args['link'] ?? 'league') === 'standings' ? 'ps_standings_url' : 'ps_league_url';
$ps_groups = ps_by_country($args['leagues'] ?? array());
if (!$ps_groups) {
    return;
}
?>
<section class="ps-slab ps-lands" data-directory>
    <header class="ps-slab-upperbar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="ps-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo ps_icon('search'); ?>
            <input type="search" id="ps-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="ps-slab-inner ps-lands-groups">
        <?php foreach ($ps_groups as $g) : ?>
            <details class="ps-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo ps_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($ps_link($l)); ?>"><?php echo ps_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="ps-lands-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="ps-landpop" data-cpop aria-labelledby="ps-ctrypop-title">
        <header class="ps-landpop-upperbar">
            <span class="ps-landpop-flagpic" data-cpop-flag></span>
            <div><h3 id="ps-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="ps-landpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="ps-landpop-catalog" data-cpop-list></ul>
    </dialog>
</section>
