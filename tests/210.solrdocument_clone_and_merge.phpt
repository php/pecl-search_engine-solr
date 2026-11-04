--TEST--
SolrDocument - clone and merge of a document with an empty field
--EXTENSIONS--
solr
--ENV--
USE_ZEND_ALLOC=0
--FILE--
<?php
$xml = '<?xml version="1.0" encoding="UTF-8"?>'
     . '<solr_document><fields><field name="tags"/></fields></solr_document>';
$a = new SolrDocument();
$a->unserialize($xml);

$b = clone $a;
var_dump($a->merge($b, true));
unset($a, $b);
echo "done\n";
?>
--EXPECT--
bool(true)
done