<?php
defined('ABSPATH') || exit;
$bzar_link = ($args['link'] ?? 'league') === 'standings' ? 'bzar_standings_url' : 'bzar_league_url';
$bzar_groups = bzar_by_country($args['leagues'] ?? array());
if (!$bzar_groups) {
    return;
}
?>
<section class="bzar-pane bzar-worldlist" data-directory>
    <header class="bzar-pane-titlebar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bzar-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bzar_icon('search'); ?>
            <input type="search" id="bzar-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bzar-pane-bulk bzar-worldlist-groups">
        <?php foreach ($bzar_groups as $g) : ?>
            <details class="bzar-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bzar_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bzar_link($l)); ?>"><?php echo bzar_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bzar-worldlist-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bzar-areapop" data-cpop aria-labelledby="bzar-ctrypop-title">
        <header class="bzar-areapop-titlebar">
            <span class="bzar-areapop-ensign" data-cpop-flag></span>
            <div><h3 id="bzar-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bzar-areapop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bzar-areapop-lineup" data-cpop-list></ul>
    </dialog>
</section>
