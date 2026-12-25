<?php
defined('ABSPATH') || exit;
$bzcl_link = ($args['link'] ?? 'league') === 'standings' ? 'bzcl_standings_url' : 'bzcl_league_url';
$bzcl_groups = bzcl_by_country($args['leagues'] ?? array());
if (!$bzcl_groups) {
    return;
}
?>
<section class="bzcl-shelf bzcl-lands" data-directory>
    <header class="bzcl-shelf-caption">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bzcl-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bzcl_icon('search'); ?>
            <input type="search" id="bzcl-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bzcl-shelf-middle bzcl-lands-groups">
        <?php foreach ($bzcl_groups as $g) : ?>
            <details class="bzcl-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bzcl_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bzcl_link($l)); ?>"><?php echo bzcl_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bzcl-lands-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bzcl-regionpop" data-cpop aria-labelledby="bzcl-ctrypop-title">
        <header class="bzcl-regionpop-caption">
            <span class="bzcl-regionpop-standard" data-cpop-flag></span>
            <div><h3 id="bzcl-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bzcl-regionpop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bzcl-regionpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
