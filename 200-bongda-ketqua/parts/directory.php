<?php
defined('ABSPATH') || exit;
$bdkq_link = ($args['link'] ?? 'league') === 'standings' ? 'bdkq_standings_url' : 'bdkq_league_url';
$bdkq_groups = bdkq_by_country($args['leagues'] ?? array());
if (!$bdkq_groups) {
    return;
}
?>
<section class="bdkq-shelf bdkq-lands" data-directory>
    <header class="bdkq-shelf-titlebar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdkq-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdkq_icon('search'); ?>
            <input type="search" id="bdkq-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdkq-shelf-bulk bdkq-lands-groups">
        <?php foreach ($bdkq_groups as $g) : ?>
            <details class="bdkq-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdkq_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdkq_link($l)); ?>"><?php echo bdkq_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdkq-lands-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdkq-regionpop" data-cpop aria-labelledby="bdkq-ctrypop-title">
        <header class="bdkq-regionpop-titlebar">
            <span class="bdkq-regionpop-ensign" data-cpop-flag></span>
            <div><h3 id="bdkq-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdkq-regionpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdkq-regionpop-roster" data-cpop-list></ul>
    </dialog>
</section>
