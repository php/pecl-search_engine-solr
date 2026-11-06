--TEST--
SolrServerException - server error message is not used as a format string
--SKIPIF--
<?php
include 'skip.if.server_not_configured.inc';
?>
--FILE--
<?php
require_once "bootstrap.inc";

$options = array (
		'hostname' => SOLR_SERVER_HOSTNAME,
		'login' => SOLR_SERVER_USERNAME,
		'password' => SOLR_SERVER_PASSWORD,
		'port' => SOLR_SERVER_PORT,
		'path' => SOLR_SERVER_PATH,
);

$client = new SolrClient($options);

/* invalid query syntax: Solr echoes the query text in its error message */
$query = new SolrQuery("lucene%d\\");

try {
	$client->query($query);
} catch (SolrServerException $e) {
	var_dump(strpos($e->getMessage(), "lucene%d") !== false);
}
?>
--EXPECT--
bool(true)
