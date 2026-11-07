--TEST--
SolrResponse - phps response writer does not instantiate arbitrary classes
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

function contains_injected($value)
{
    if ($value instanceof SolrTestInjected) {
        return true;
    }
    if (is_array($value) || is_object($value)) {
        foreach ((array) $value as $item) {
            if (contains_injected($item)) {
                return true;
            }
        }
    }
    return false;
}

/* fake Solr server: answers every request with a phps body containing an object */
$probe = stream_socket_server('tcp://127.0.0.1:0');
$port  = (int) substr(strrchr(stream_socket_get_name($probe, false), ':'), 1);
fclose($probe);

$server = proc_open(
    [PHP_BINARY, '-n', '-S', "127.0.0.1:$port", __DIR__ . '/files/phps_object_response.php'],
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

$response = $client->query(new SolrQuery('*:*'));
$result   = $response->getResponse();

var_dump(SolrTestInjected::$woken);
var_dump(contains_injected($result));

proc_terminate($server);
proc_close($server);
?>
--EXPECT--
bool(false)
bool(false)
