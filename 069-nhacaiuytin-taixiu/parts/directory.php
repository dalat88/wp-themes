<?php
defined('ABSPATH') || exit;
$utou_link = ($args['link'] ?? 'league') === 'standings' ? 'utou_standings_url' : 'utou_league_url';
$utou_groups = utou_by_country($args['leagues'] ?? array());
if (!$utou_groups) {
    return;
}
?>
<section class="utou-module utou-lands" data-directory>
    <header class="utou-module-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="utou-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo utou_icon('search'); ?>
            <input type="search" id="utou-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="utou-module-core utou-lands-groups">
        <?php foreach ($utou_groups as $g) : ?>
            <details class="utou-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo utou_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($utou_link($l)); ?>"><?php echo utou_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="utou-lands-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="utou-nationbox" data-cpop aria-labelledby="utou-ctrypop-title">
        <header class="utou-nationbox-lintel">
            <span class="utou-nationbox-nationflag" data-cpop-flag></span>
            <div><h3 id="utou-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="utou-nationbox-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="utou-nationbox-items" data-cpop-list></ul>
    </dialog>
</section>
