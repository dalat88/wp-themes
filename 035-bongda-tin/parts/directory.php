<?php
defined('ABSPATH') || exit;
$bdtn_link = ($args['link'] ?? 'league') === 'standings' ? 'bdtn_standings_url' : 'bdtn_league_url';
$bdtn_groups = bdtn_by_country($args['leagues'] ?? array());
if (!$bdtn_groups) {
    return;
}
?>
<section class="bdtn-frame bdtn-globe" data-directory>
    <header class="bdtn-frame-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdtn-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdtn_icon('search'); ?>
            <input type="search" id="bdtn-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdtn-frame-core bdtn-globe-groups">
        <?php foreach ($bdtn_groups as $g) : ?>
            <details class="bdtn-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdtn_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdtn_link($l)); ?>"><?php echo bdtn_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdtn-globe-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdtn-landpop" data-cpop aria-labelledby="bdtn-ctrypop-title">
        <header class="bdtn-landpop-frontline">
            <span class="bdtn-landpop-nationflag" data-cpop-flag></span>
            <div><h3 id="bdtn-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdtn-landpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdtn-landpop-stack" data-cpop-list></ul>
    </dialog>
</section>
