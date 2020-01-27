<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('On Message'),
                  'EVENT'=>'onmessage',
                  'INFO'=>'%func%($self, $message)',
                  'ICON'=>'onmessage'
                  );
$result[] = array(
                  'CAPTION'=>t('On Error'),
                  'EVENT'=>'onerror',
                  'INFO'=>'%func%($self, $error)',
                  'ICON'=>'onerror'
                  );

return $result;