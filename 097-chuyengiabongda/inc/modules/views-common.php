<?php
defined('ABSPATH') || exit;

function s233_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s233_contact_form(), 'ttl' => -1);
}
