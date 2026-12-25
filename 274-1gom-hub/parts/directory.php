<?php
defined('ABSPATH') || exit;
$gohu_link = ($args['link'] ?? 'league') === 'standings' ? 'gohu_standings_url' : 'gohu_league_url';
$gohu_groups = gohu_by_country($args['leagues'] ?? array());
if (!$gohu_groups) {
    return;
}
?>
<section class="gohu-unit gohu-lands" data-directory>
    <header class="gohu-unit-header">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="gohu-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo gohu_icon('search'); ?>
            <input type="search" id="gohu-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="gohu-unit-content gohu-lands-groups">
        <?php foreach ($gohu_groups as $g) : ?>
            <details class="gohu-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo gohu_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($gohu_link($l)); ?>"><?php echo gohu_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="gohu-lands-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="gohu-areapop" data-cpop aria-labelledby="gohu-ctrypop-title">
        <header class="gohu-areapop-header">
            <span class="gohu-areapop-pennant" data-cpop-flag></span>
            <div><h3 id="gohu-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="gohu-areapop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="gohu-areapop-roster" data-cpop-list></ul>
    </dialog>
</section>
