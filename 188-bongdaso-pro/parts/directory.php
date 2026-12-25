<?php
defined('ABSPATH') || exit;
$bdp_link = ($args['link'] ?? 'league') === 'standings' ? 'bdp_standings_url' : 'bdp_league_url';
$bdp_groups = bdp_by_country($args['leagues'] ?? array());
if (!$bdp_groups) {
    return;
}
?>
<section class="bdp-compartment bdp-nations" data-directory>
    <header class="bdp-compartment-topline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdp-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdp_icon('search'); ?>
            <input type="search" id="bdp-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdp-compartment-bulk bdp-nations-groups">
        <?php foreach ($bdp_groups as $g) : ?>
            <details class="bdp-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdp_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdp_link($l)); ?>"><?php echo bdp_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdp-nations-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdp-regionpop" data-cpop aria-labelledby="bdp-ctrypop-title">
        <header class="bdp-regionpop-topline">
            <span class="bdp-regionpop-nationflag" data-cpop-flag></span>
            <div><h3 id="bdp-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdp-regionpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdp-regionpop-roster" data-cpop-list></ul>
    </dialog>
</section>
