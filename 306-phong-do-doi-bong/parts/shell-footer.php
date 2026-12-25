<?php
defined('ABSPATH') || exit;
?>
<footer class="s138-clasp">
    <svg class="s138-clasp-loop" viewBox="0 0 1440 150" preserveAspectRatio="xMidYMin slice" aria-hidden="true"><path class="s138-clasp-fill" d="M0 0C300 130 560 140 720 140S1140 130 1440 0V150H0Z"/><path class="s138-clasp-line" d="M0 0C300 130 560 140 720 140S1140 130 1440 0"/><?php foreach (array(array(130, 50, 9), array(262, 88, 13), array(404, 115, 10), array(552, 132, 16), array(720, 140, 22), array(888, 132, 16), array(1036, 115, 10), array(1178, 88, 13), array(1310, 50, 9)) as $i => [$x, $y, $size]) : ?><circle class="s138-clasp-<?php echo $i % 3; ?>" cx="<?php echo $x; ?>" cy="<?php echo $y; ?>" r="<?php echo $size; ?>"/><?php endforeach; ?></svg>
    <div class="s138-clasp-in">
        <div class="s138-clasp-say">
            <p><?php echo esc_html(S138_SITE['about']); ?></p>
            <small>Người làm trang không đại diện cho đội bóng, giải đấu hay nhà tổ chức. © <?php echo esc_html(s138_time('Y')); ?></small>
        </div>
        <div class="s138-clasp-links"><?php echo s138_foot_columns(); ?></div>
        <?php echo s138_nav('legal', 's138-clasp-legal', 'Chính sách'); ?>
    </div>
</footer>
