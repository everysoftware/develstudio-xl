<?

$result = array();

PropertiesList::add('DefaultVisual', &$result, array('Enabled', 'Visible'));
				  
$result[] = array('CAPTION'=>'color', 'PROP'=>'color');

$result[] = array(
                  'CAPTION'=>t('Hint'),
                  'TYPE'=>'text',
                  'PROP'=>'hint',
                  );
				  
return $result;