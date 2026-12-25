<?php
defined('ABSPATH') || exit;

function s255_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s255_contact_form(), 'ttl' => -1);
}
