--TEST--
SolrClient - malformed JSON error responses raise SolrClientException
--EXTENSIONS--
solr
--ENV--
USE_ZEND_ALLOC=0
--SKIPIF--
<?php
if (!function_exists('proc_open')) die('skip proc_open not available');
?>
--FILE--
<?php
/* only the exceptions matter here, not the parser's notices and warnings */
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

/* fake Solr server: HTTP 500 with a JSON error body of the wrong shape */
$probe = stream_socket_server('tcp://127.0.0.1:0');
$port  = (int) substr(strrchr(stream_socket_get_name($probe, false), ':'), 1);
fclose($probe);

$server = proc_open(
    [PHP_BINARY, '-n', '-S', "127.0.0.1:$port", __DIR__ . '/files/json_error_malformed_response.php'],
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
    'wt'       => 'json',
));

foreach (array('scalar', 'error_int', 'msg_int', 'code_str') as $case) {
    $query = new SolrQuery($case);
    try {
        $client->query($query);
        echo $case, ": no exception\n";
    } catch (SolrException $e) {
        echo $case, ": ", get_class($e), "\n";
    }
}

proc_terminate($server);
proc_close($server);
?>
--EXPECT--
scalar: SolrClientException
error_int: SolrClientException
msg_int: SolrClientException
code_str: SolrClientException
