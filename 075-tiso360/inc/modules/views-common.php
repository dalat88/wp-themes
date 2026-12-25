<?php
defined('ABSPATH') || exit;

function s204_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s204_contact_form(), 'ttl' => -1);
}
