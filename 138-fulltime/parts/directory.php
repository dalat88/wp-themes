<?php
defined('ABSPATH') || exit;
$ft_link = ($args['link'] ?? 'league') === 'standings' ? 'ft_standings_url' : 'ft_league_url';
$ft_groups = ft_by_country($args['leagues'] ?? array());
if (!$ft_groups) {
    return;
}
?>
<section class="ft-sheet ft-lands" data-directory>
    <header class="ft-sheet-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="ft-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo ft_icon('search'); ?>
            <input type="search" id="ft-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="ft-sheet-content ft-lands-groups">
        <?php foreach ($ft_groups as $g) : ?>
            <details class="ft-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo ft_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($ft_link($l)); ?>"><?php echo ft_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="ft-lands-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="ft-nationbox" data-cpop aria-labelledby="ft-ctrypop-title">
        <header class="ft-nationbox-masthead">
            <span class="ft-nationbox-standard" data-cpop-flag></span>
            <div><h3 id="ft-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="ft-nationbox-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="ft-nationbox-catalog" data-cpop-list></ul>
    </dialog>
</section>
