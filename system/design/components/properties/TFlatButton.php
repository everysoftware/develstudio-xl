<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('Text'),
                  'TYPE'=>'text',
                  'PROP'=>'caption',
                  'UPDATE_DSGN'=>1,
                  );
				  
PropertiesList::add ('Font', &$result);
PropertiesList::add('DefaultVisual', &$result);

$result[] = array(
                  'CAPTION'=>t('Color'),
                  'TYPE'=>'color',
                  'PROP'=>'color',
                  );
$result[] = array(
                  'CAPTION'=>t('Pressed color'),
                  'TYPE'=>'color',
                  'PROP'=>'pressedColor',
                  );
$result[] = array(
                  'CAPTION'=>t('Entered color'),
                  'TYPE'=>'color',
                  'PROP'=>'enteredColor',
                  );
$result[] = array(
                  'CAPTION'=>t('Hint'),
                  'TYPE'=>'text',
                  'PROP'=>'hint',
                  );

return $result;