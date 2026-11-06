--TEST--
SolrClient::sendUpdateStream - Request Validation
--EXTENSIONS--
solr
--FILE--
<?php
$client = new SolrClient(array('hostname' => '127.0.0.1'));

$notARequest = new stdClass;
try { $client->sendUpdateStream($notARequest); }
catch (TypeError $e) { echo get_class($e), "\n"; }

$notARequest = 1;
try { $client->sendUpdateStream($notARequest); }
catch (TypeError $e) { echo get_class($e), "\n"; }
?>
--EXPECT--
TypeError
TypeError
