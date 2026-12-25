<?php
defined('ABSPATH') || exit;
$utgd_link = ($args['link'] ?? 'league') === 'standings' ? 'utgd_standings_url' : 'utgd_league_url';
$utgd_groups = utgd_by_country($args['leagues'] ?? array());
if (!$utgd_groups) {
    return;
}
?>
<section class="utgd-slab utgd-lands" data-directory>
    <header class="utgd-slab-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="utgd-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo utgd_icon('search'); ?>
            <input type="search" id="utgd-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="utgd-slab-middle utgd-lands-groups">
        <?php foreach ($utgd_groups as $g) : ?>
            <details class="utgd-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo utgd_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($utgd_link($l)); ?>"><?php echo utgd_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="utgd-lands-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="utgd-countrybox" data-cpop aria-labelledby="utgd-ctrypop-title">
        <header class="utgd-countrybox-capline">
            <span class="utgd-countrybox-flagpic" data-cpop-flag></span>
            <div><h3 id="utgd-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="utgd-countrybox-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="utgd-countrybox-stack" data-cpop-list></ul>
    </dialog>
</section>
