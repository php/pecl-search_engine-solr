--TEST--
SolrClient - phps error responses do not instantiate arbitrary classes
--EXTENSIONS--
solr
--SKIPIF--
<?php
if (!function_exists('proc_open')) die('skip proc_open not available');
?>
--FILE--
<?php
class SolrTestInjected
{
    public static $woken = false;

    public function __wakeup()
    {
        self::$woken = true;
    }
}

/* fake Solr server: HTTP 500 with a phps error body containing an object */
$probe = stream_socket_server('tcp://127.0.0.1:0');
$port  = (int) substr(strrchr(stream_socket_get_name($probe, false), ':'), 1);
fclose($probe);

$server = proc_open(
    [PHP_BINARY, '-n', '-S', "127.0.0.1:$port", __DIR__ . '/files/phps_error_object_response.php'],
    [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']],
    $pipes
);

for ($i = 0; $i < 50 && !@fsockopen('127.0.0.1', $port); $i++) {
    usleep(100000);
}

$client = new SolrClient(array(
    'hostname' => '127.0.0.1',
    'port'     => $port,
    'path'     => 'solr',
    'wt'       => 'phps',
));

/* the error itself must still be reported */
try {
    $client->query(new SolrQuery('*:*'));
    echo "no exception\n";
} catch (SolrServerException $e) {
    echo "SolrServerException {$e->getCode()} {$e->getMessage()}\n";
}

/* but the object in the body must not have been created */
var_dump(SolrTestInjected::$woken);

proc_terminate($server);
proc_close($server);
?>
--EXPECT--
SolrServerException 400 Bad query
bool(false)
