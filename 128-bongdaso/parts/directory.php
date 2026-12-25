<?php
defined('ABSPATH') || exit;
$bds_link = ($args['link'] ?? 'league') === 'standings' ? 'bds_standings_url' : 'bds_league_url';
$bds_groups = bds_by_country($args['leagues'] ?? array());
if (!$bds_groups) {
    return;
}
?>
<section class="bds-pane bds-globe" data-directory>
    <header class="bds-pane-header">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bds-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bds_icon('search'); ?>
            <input type="search" id="bds-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bds-pane-core bds-globe-groups">
        <?php foreach ($bds_groups as $g) : ?>
            <details class="bds-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bds_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bds_link($l)); ?>"><?php echo bds_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bds-globe-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bds-regionpop" data-cpop aria-labelledby="bds-ctrypop-title">
        <header class="bds-regionpop-header">
            <span class="bds-regionpop-nationflag" data-cpop-flag></span>
            <div><h3 id="bds-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bds-regionpop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bds-regionpop-catalog" data-cpop-list></ul>
    </dialog>
</section>
