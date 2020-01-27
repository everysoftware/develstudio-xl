<?

$result = array();


$result[] = array(
                  'CAPTION'=>t('start'),
                  'PROP'=>'start',
                  'INLINE'=>'start ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('getMessage'),
                  'PROP'=>'getMessage',
                  'INLINE'=>'getMessage ( void ) : IMessageApi',
                  );				  

$result[] = array(
                  'CAPTION'=>t('request'),
                  'PROP'=>'request',
                  'INLINE'=>'request ( string method, array parameters, bool to_array = true )',
                  );
$result[] = array(
                  'CAPTION'=>t('stop'),
                  'PROP'=>'stop',
                  'INLINE'=>'stop ( void )',
                  );

$result[] = array(
                  'CAPTION'=>t('Perform'),
                  'PROP'=>'perform',
                  'INLINE'=>'perform ( string msg, int hparam, int lparam )',
                  );

$result[] = array(
                  'CAPTION'=>t('Create'),
                  'PROP'=>'create',
                  'INLINE'=>'create ( [object parent = activeForm] )',
                  );

$result[] = array(
                  'CAPTION'=>t('Free'),
                  'PROP'=>'free()',
                  'INLINE'=>'free ( void )',
                  );
return $result;