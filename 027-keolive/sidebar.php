<?php
defined('ABSPATH') || exit;
?>
<aside class="s227-lateral" aria-label="Cột phụ">
    <?php
    echo s227_section('Đọc tiếp', s227_post_grid(s227_posts(5, '', 1), 's227-pieces-slim'));
    dynamic_sidebar('s227-lateral');
    ?>
</aside>
