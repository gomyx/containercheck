<?php
require __DIR__ . '/../src/ContainerCode.php';
use ContainerCheck\ContainerCode;
$ok = ContainerCode::isValid('CSQU3054383') && ContainerCode::isValid('MSKU 907032-3')
   && !ContainerCode::isValid('CSQU3054384') && ContainerCode::checkDigit('CSQU305438') === 3;
echo $ok ? "ok\n" : "FAIL\n"; exit($ok ? 0 : 1);
