<?php
defined('ABSPATH') || exit;

function s289_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s289_contact_form(), 'ttl' => -1);
}
