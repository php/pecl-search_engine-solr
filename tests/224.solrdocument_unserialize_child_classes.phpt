--TEST--
SolrDocument - unserialize accepts only SolrDocument objects as child documents
--EXTENSIONS--
solr
--SKIPIF--
<?php if (PHP_VERSION_ID < 80100) die("skip PHP 8.1+ only"); ?>
--FILE--
<?php
/* only the outcome matters here, not the warnings about rejected children */
error_reporting(E_ALL & ~E_WARNING);

class SolrTestInjected
{
    public static $woken = false;

    public function __wakeup()
    {
        self::$woken = true;
    }
}

/* builds a serialized SolrDocument whose only child is the given serialized value */
function document_with_child($serialized_child)
{
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'
         . '<solr_document>'
         .   '<fields><field name="id"><field_value>parent</field_value></field></fields>'
         .   '<child_docs><dochash>' . base64_encode($serialized_child) . '</dochash></child_docs>'
         . '</solr_document>';

    /* same layout as SolrDocument::__serialize(): array('xml' => ...) */
    return 'O:12:"SolrDocument":1:{' . substr(serialize(array('xml' => $xml)), strlen('a:1:{'));
}

/* a child of another class must not be created */
$doc = unserialize(document_with_child('O:16:"SolrTestInjected":0:{}'));
var_dump(SolrTestInjected::$woken);
var_dump($doc->getChildDocumentsCount());

/* a child that is not an object must not reach getInputDocument() */
$doc = unserialize(document_with_child('i:5;'));
var_dump($doc->getChildDocumentsCount());
var_dump($doc->getInputDocument() instanceof SolrInputDocument);
?>
--EXPECT--
bool(false)
int(0)
int(0)
bool(true)
