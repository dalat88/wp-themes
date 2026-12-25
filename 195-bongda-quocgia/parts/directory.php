<?php
defined('ABSPATH') || exit;
$bzqg_link = ($args['link'] ?? 'league') === 'standings' ? 'bzqg_standings_url' : 'bzqg_league_url';
$bzqg_groups = bzqg_by_country($args['leagues'] ?? array());
if (!$bzqg_groups) {
    return;
}
?>
<section class="bzqg-section bzqg-globe" data-directory>
    <header class="bzqg-section-topline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bzqg-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bzqg_icon('search'); ?>
            <input type="search" id="bzqg-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bzqg-section-bulk bzqg-globe-groups">
        <?php foreach ($bzqg_groups as $g) : ?>
            <details class="bzqg-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bzqg_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bzqg_link($l)); ?>"><?php echo bzqg_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bzqg-globe-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bzqg-regionpop" data-cpop aria-labelledby="bzqg-ctrypop-title">
        <header class="bzqg-regionpop-topline">
            <span class="bzqg-regionpop-flagpic" data-cpop-flag></span>
            <div><h3 id="bzqg-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bzqg-regionpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bzqg-regionpop-stack" data-cpop-list></ul>
    </dialog>
</section>
