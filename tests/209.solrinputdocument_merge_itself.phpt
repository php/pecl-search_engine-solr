--TEST--
SolrInputDocument::merge - merging a document into itself leaves it unchanged
--EXTENSIONS--
solr
--ENV--
USE_ZEND_ALLOC=0
--FILE--
<?php
$doc = new SolrInputDocument();
$doc->addField('id', 'tgt-1');
$doc->addField('title', 'Target Title');

var_dump($doc->merge($doc, true));
var_dump($doc->getFieldCount());
var_dump($doc->getFieldNames());
echo $doc->getField('title')->values[0], "\n";
?>
--EXPECT--
bool(true)
int(2)
array(2) {
  [0]=>
  string(2) "id"
  [1]=>
  string(5) "title"
}
Target Title