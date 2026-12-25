<?php
defined('ABSPATH') || exit;
?>
<aside class="s136-sidepart" aria-label="Cột phụ">
    <?php
    echo s136_section('Đọc tiếp', s136_post_grid(s136_posts(5, '', 1), 's136-newslist-slim'));
    dynamic_sidebar('s136-sidepart');
    ?>
</aside>
