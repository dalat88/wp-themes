<?php
defined('ABSPATH') || exit;
$bdhh_link = ($args['link'] ?? 'league') === 'standings' ? 'bdhh_standings_url' : 'bdhh_league_url';
$bdhh_groups = bdhh_by_country($args['leagues'] ?? array());
if (!$bdhh_groups) {
    return;
}
?>
<section class="bdhh-block bdhh-worldmap" data-directory>
    <header class="bdhh-block-upperbar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdhh-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdhh_icon('search'); ?>
            <input type="search" id="bdhh-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdhh-block-inner bdhh-worldmap-groups">
        <?php foreach ($bdhh_groups as $g) : ?>
            <details class="bdhh-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdhh_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdhh_link($l)); ?>"><?php echo bdhh_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdhh-worldmap-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdhh-regionpop" data-cpop aria-labelledby="bdhh-ctrypop-title">
        <header class="bdhh-regionpop-upperbar">
            <span class="bdhh-regionpop-flagpic" data-cpop-flag></span>
            <div><h3 id="bdhh-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdhh-regionpop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdhh-regionpop-roster" data-cpop-list></ul>
    </dialog>
</section>
