<?php
defined('ABSPATH') || exit;

function s294_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s294_contact_form(), 'ttl' => -1);
}
