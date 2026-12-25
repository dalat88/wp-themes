<?php
defined('ABSPATH') || exit;

function s244_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s244_contact_form(), 'ttl' => -1);
}
