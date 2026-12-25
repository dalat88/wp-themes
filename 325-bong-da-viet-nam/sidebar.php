<?php
defined('ABSPATH') || exit;

$here = get_the_ID();
$more = array_slice(array_filter(s146_posts(5), fn ($p) => $p['id'] !== $here), 0, 3);
?>
<aside class="s146-porch" aria-label="Chuyện kế bên">
    <?php
    echo s146_section('Chuyện kế bên', s146_post_grid($more));
    dynamic_sidebar('s146-flank');
    ?>
</aside>
