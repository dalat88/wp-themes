<?php
defined('ABSPATH') || exit;

$here = get_the_ID();
$more = array_slice(array_filter(s147_posts(6), fn ($p) => $p['id'] !== $here), 0, 5);
?>
<aside class="s147-transfer" aria-label="Đổi tuyến">
    <h2>Đổi tuyến</h2>
    <?php
    echo '<div class="s147-stories">' . implode('', array_map('s147_ui_post', $more)) . '</div>';
    dynamic_sidebar('s147-flank');
    ?>
</aside>
