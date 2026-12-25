<?php
defined('ABSPATH') || exit;
$bdl_link = ($args['link'] ?? 'league') === 'standings' ? 'bdl_standings_url' : 'bdl_league_url';
$bdl_groups = bdl_by_country($args['leagues'] ?? array());
if (!$bdl_groups) {
    return;
}
?>
<section class="bdl-shelf bdl-nations" data-directory>
    <header class="bdl-shelf-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdl-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdl_icon('search'); ?>
            <input type="search" id="bdl-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdl-shelf-inner bdl-nations-groups">
        <?php foreach ($bdl_groups as $g) : ?>
            <details class="bdl-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdl_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdl_link($l)); ?>"><?php echo bdl_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdl-nations-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdl-landpop" data-cpop aria-labelledby="bdl-ctrypop-title">
        <header class="bdl-landpop-heading">
            <span class="bdl-landpop-nationflag" data-cpop-flag></span>
            <div><h3 id="bdl-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdl-landpop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdl-landpop-series" data-cpop-list></ul>
    </dialog>
</section>
