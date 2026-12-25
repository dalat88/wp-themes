<?php
defined('ABSPATH') || exit;
$kni_link = ($args['link'] ?? 'league') === 'standings' ? 'kni_standings_url' : 'kni_league_url';
$kni_groups = kni_by_country($args['leagues'] ?? array());
if (!$kni_groups) {
    return;
}
?>
<section class="kni-pane kni-lands" data-directory>
    <header class="kni-pane-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kni-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kni_icon('search'); ?>
            <input type="search" id="kni-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kni-pane-inner kni-lands-groups">
        <?php foreach ($kni_groups as $g) : ?>
            <details class="kni-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kni_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kni_link($l)); ?>"><?php echo kni_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kni-lands-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kni-nationbox" data-cpop aria-labelledby="kni-ctrypop-title">
        <header class="kni-nationbox-masthead">
            <span class="kni-nationbox-ensign" data-cpop-flag></span>
            <div><h3 id="kni-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kni-nationbox-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kni-nationbox-stack" data-cpop-list></ul>
    </dialog>
</section>
