<?php
defined('ABSPATH') || exit;
$bzke_link = ($args['link'] ?? 'league') === 'standings' ? 'bzke_standings_url' : 'bzke_league_url';
$bzke_groups = bzke_by_country($args['leagues'] ?? array());
if (!$bzke_groups) {
    return;
}
?>
<section class="bzke-section bzke-worldlist" data-directory>
    <header class="bzke-section-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bzke-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bzke_icon('search'); ?>
            <input type="search" id="bzke-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bzke-section-bulk bzke-worldlist-groups">
        <?php foreach ($bzke_groups as $g) : ?>
            <details class="bzke-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bzke_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bzke_link($l)); ?>"><?php echo bzke_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bzke-worldlist-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bzke-nationbox" data-cpop aria-labelledby="bzke-ctrypop-title">
        <header class="bzke-nationbox-heading">
            <span class="bzke-nationbox-nationflag" data-cpop-flag></span>
            <div><h3 id="bzke-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bzke-nationbox-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bzke-nationbox-series" data-cpop-list></ul>
    </dialog>
</section>
