--TEST--
SolrClient - XML error responses: msg preferred over trace, missing or empty elements handled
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

/* fake Solr server: HTTP 500 with an XML error body */
$probe = stream_socket_server('tcp://127.0.0.1:0');
$port  = (int) substr(strrchr(stream_socket_get_name($probe, false), ':'), 1);
fclose($probe);

$server = proc_open(
    [PHP_BINARY, '-n', '-S', "127.0.0.1:$port", __DIR__ . '/files/xml_error_response.php'],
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
));

/* sends a query and prints which exception the error response turned into */
function query_and_report(SolrClient $client, $case)
{
    try {
        $client->query(new SolrQuery($case));
        echo "$case: no exception\n";
    } catch (SolrServerException $e) {
        echo "$case: SolrServerException {$e->getCode()} {$e->getMessage()}\n";
    } catch (SolrClientException $e) {
        echo "$case: SolrClientException\n";
    }
}

/* msg and trace both present: msg must be the message */
query_and_report($client, 'msg_and_trace');

/* no <lst name="error"> at all */
query_and_report($client, 'no_error');

/* <str name="trace"/> has no text */
query_and_report($client, 'empty_trace');

proc_terminate($server);
proc_close($server);
?>
--EXPECT--
msg_and_trace: SolrServerException 400 Bad query
no_error: SolrClientException
empty_trace: SolrServerException 400 Bad query
