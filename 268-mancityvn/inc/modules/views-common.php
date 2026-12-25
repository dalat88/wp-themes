<?php
defined('ABSPATH') || exit;

function s274_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s274_contact_form(), 'ttl' => -1);
}
