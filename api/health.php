
<?php
require __DIR__ . '/db.php';

db();

json_out([
    'ok' => true,
    'message' => 'PanukalaLumina API and database connection are working'
]);
