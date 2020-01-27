<?

$result = array();

PropertiesList::add('DefaultVisual', &$result);

$result[] = array(
                  'CAPTION'=>t('Type'),
                  'TYPE'=>'files',
                  'PROP'=>'type',
				  'DIR'=>DOC_ROOT . '/images/gifs',
				  'EXT'=>'gif',
				  'RECURSIVE'=>false,
				  );
				  
$result[] = array(
                  'CAPTION'=>t('Hint'),
                  'TYPE'=>'text',
                  'PROP'=>'hint',
                  );

return $result;