<?php
// Запрет прямого доступа к папке data
header('HTTP/1.0 403 Forbidden');
echo 'Доступ запрещён';
exit;