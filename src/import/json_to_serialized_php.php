#!/usr/bin/env php
<?php

declare(strict_types=1);

$data = file_get_contents('php://stdin');
if ($data === false) {
    throw new RuntimeException('Can not read JSON from standard input');
}
echo serialize(json_decode($data, true, 512, JSON_THROW_ON_ERROR));
