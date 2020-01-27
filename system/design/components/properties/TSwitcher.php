<?

$result = array();

PropertiesList::add('DefaultVisual', &$result);

$result[] = array(
                  'CAPTION'=>t('Enabled color'),
                  'TYPE'=>'color',
                  'PROP'=>'enabledColor',
                  );
				  
$result[] = array(
                  'CAPTION'=>t('Disabled color'),
                  'TYPE'=>'color',
                  'PROP'=>'disabledColor',
                  );
				  
$result[] = array(
                  'CAPTION'=>t('Switched'),
                  'TYPE'=>'check',
                  'PROP'=>'switched',
                  );
				  
$result[] = array(
                  'CAPTION'=>t('Smoothness'),
                  'TYPE'=>'check',
                  'PROP'=>'smoothness',
                  );

$result[] = array(
                  'CAPTION'=>t('Hint'),
                  'TYPE'=>'text',
                  'PROP'=>'hint',
                  );

return $result;