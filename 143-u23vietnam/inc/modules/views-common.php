<?php
defined('ABSPATH') || exit;

function s293_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s293_contact_form(), 'ttl' => -1);
}
