<?php
/* Router for PHP's built-in web server, used by 221.solrclient_json_error_malformed.phpt.
 * Answers with HTTP 500 and a JSON error body of the wrong shape, chosen by the query (q).
 * SolrClient::query() sends q as a form POST, so read it from $_POST. */
$bodies = array(
    'scalar'     => '123',                                /* top level is not an object */
    'error_int'  => '{"error":5}',                        /* "error" is not an object   */
    'msg_int'    => '{"error":{"msg":123}}',              /* "msg" is not a string      */
    'code_str'   => '{"error":{"code":"x","msg":"m"}}',   /* "code" is not an integer   */
);

http_response_code(500);
header('Content-Type: application/json');
$q = isset($_POST['q']) ? $_POST['q'] : '';
echo isset($bodies[$q]) ? $bodies[$q] : '{}';
