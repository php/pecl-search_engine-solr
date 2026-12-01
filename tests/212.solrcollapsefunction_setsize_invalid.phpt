--TEST--
SolrCollapseFunction::setSize - non-int argument is rejected and not used
--EXTENSIONS--
solr
--FILE--
<?php
$cf = new SolrCollapseFunction('category');
$cf->setSize(3);

try {
    $cf->setSize(3.14159);
} catch (SolrIllegalArgumentException $e) {
    echo $e->getMessage(), "\n";
}

var_dump($cf->getSize());
?>
--EXPECT--
Argument 1 must be an int
string(1) "3"
