<?php
defined('ABSPATH') || exit;
$knt_link = ($args['link'] ?? 'league') === 'standings' ? 'knt_standings_url' : 'knt_league_url';
$knt_groups = knt_by_country($args['leagues'] ?? array());
if (!$knt_groups) {
    return;
}
?>
<section class="knt-bay knt-lands" data-directory>
    <header class="knt-bay-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knt-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knt_icon('search'); ?>
            <input type="search" id="knt-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knt-bay-core knt-lands-groups">
        <?php foreach ($knt_groups as $g) : ?>
            <details class="knt-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knt_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knt_link($l)); ?>"><?php echo knt_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knt-lands-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knt-nationpop" data-cpop aria-labelledby="knt-ctrypop-title">
        <header class="knt-nationpop-masthead">
            <span class="knt-nationpop-standard" data-cpop-flag></span>
            <div><h3 id="knt-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knt-nationpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knt-nationpop-items" data-cpop-list></ul>
    </dialog>
</section>
