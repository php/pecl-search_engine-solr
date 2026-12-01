<?php
/* Router for PHP's built-in web server, used by 222.solrclient_xml_error_response.phpt.
 * Answers with HTTP 500 and an XML error body chosen by the query (q).
 * SolrClient::query() sends q as a form POST, so read it from $_POST. */
$bodies = array(
    /* msg and trace both present, as Solr sends them: msg must win */
    'msg_and_trace' => <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<response>
  <lst name="error">
    <str name="msg">Bad query</str>
    <str name="trace">org.apache.solr.common.SolrException: Bad query</str>
    <int name="code">400</int>
  </lst>
</response>
XML,
    /* no error element: the xpath matches nothing */
    'no_error' => <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<response>
  <lst name="responseHeader"><int name="status">500</int></lst>
</response>
XML,
    /* empty trace element: it has no text child */
    'empty_trace' => <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<response>
  <lst name="error">
    <str name="msg">Bad query</str>
    <str name="trace"/>
    <int name="code">400</int>
  </lst>
</response>
XML,
);

http_response_code(500);
header('Content-Type: application/xml; charset=UTF-8');
$q = isset($_POST['q']) ? $_POST['q'] : '';
echo isset($bodies[$q]) ? $bodies[$q] : '<response/>';
