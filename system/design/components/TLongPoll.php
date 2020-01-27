<?

$result = array();

$result['GROUP']   = 'internet';
$result['CLASS']   = basenameNoExt(__FILE__);
$result['CAPTION'] = t('TLongPoll_Caption');
$result['SORT']    = 600;
$result['NAME']    = 'longPoll';

$result['MODULES'] = array('php_curl.dll');

return $result;