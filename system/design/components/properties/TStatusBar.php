<?

$result = array();


$result[] = array(
                  'CAPTION'=>t('Text'),
                  'TYPE'=>'text',
                  'PROP'=>'simpleText',
                  );

PropertiesList::add ('Font', &$result);
PropertiesList::add('DefaultVisual', &$result);

$result[] = array(
                  'CAPTION'=>t('Auto Hint'),
                  'TYPE'=>'check',
                  'PROP'=>'autoHint',
                  );


$result[] = array(
                  'CAPTION'=>t('Use System Font'),
                  'TYPE'=>'check',
                  'PROP'=>'useSystemFont',
                  );


return $result;