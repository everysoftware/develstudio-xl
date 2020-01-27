<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('Images'),
                  'TYPE'=>'',
                  'PROP'=>'images',
				  'CLASS'=>'TImageList'
                  );
				  
PropertiesList::add('DefaultVisual', &$result);

$result[] = array(
                  'CAPTION'=>t('Tabs'),
                  'TYPE'=>'text',
                  'PROP'=>'text',
                  );
				  
PropertiesList::add ('Font', &$result);


$result[] = array(
                  'CAPTION'=>t('Tab Index'),
                  'TYPE'=>'number',
                  'PROP'=>'tabIndex',
                  );
$result[] = array(
                  'CAPTION'=>t('Tab width'),
                  'TYPE'=>'number',
                  'PROP'=>'tabWidth',
                  );
$result[] = array(
                  'CAPTION'=>t('Tab height'),
                  'TYPE'=>'number',
                  'PROP'=>'tabHeight',
                  );
$result[] = array(
                  'CAPTION'=>t('Tab Position'),
                  'TYPE'=>'combo',
                  'PROP'=>'tabPosition',
                  'VALUES'=>array('tpTop', 'tpBottom', 'tpRight', 'tpLeft'),
                  );
$result[] = array(
                  'CAPTION'=>t('Hot Track'),
                  'TYPE'=>'check',
                  'PROP'=>'hotTrack',
                  );

$result[] = array(
                  'CAPTION'=>t('Style'),
                  'TYPE'=>'combo',
                  'PROP'=>'style',
                  'VALUES'=>array('tsTabs', 'tsButtons', 'tsFlatButtons'),
                  );
$result[] = array(
                  'CAPTION'=>t('MultiLine'),
                  'TYPE'=>'check',
                  'PROP'=>'multiLine',
                  );
$result[] = array(
                  'CAPTION'=>t('Owner Draw'),
                  'TYPE'=>'check',
                  'PROP'=>'ownerDraw',
                  );
$result[] = array(
                  'CAPTION'=>t('Ragged Right'),
                  'TYPE'=>'check',
                  'PROP'=>'raggedRight',
                  );
$result[] = array(
                  'CAPTION'=>t('Scroll Opposite'),
                  'TYPE'=>'check',
                  'PROP'=>'scrollOpposite',
                  );
$result[] = array(
                  'CAPTION'=>t('Hint'),
                  'TYPE'=>'text',
                  'PROP'=>'hint',
                  );
$result[] = array(
                  'CAPTION'=>t('Tab Order'),
                  'TYPE'=>'number',
                  'PROP'=>'tabOrder',
                  );
$result[] = array(
                  'CAPTION'=>t('Tab Stop'),
                  'TYPE'=>'check',
                  'PROP'=>'tabStop',
                  );
return $result;