<?

$result = array();

PropertiesList::add('DefaultVisual', &$result);

$result[] = array(
                  'CAPTION'=>t('Text'),
                  'TYPE'=>'text',
                  'PROP'=>'caption',
                  'UPDATE_DSGN'=>1,
                  );
				  
PropertiesList::add ('Font', &$result);
PropertiesList::add ('Color', &$result);

$result[] = array(
                  'CAPTION'=>t('Auto Size'),
                  'TYPE'=>'check',
                  'PROP'=>'autoSize',
                  'UPDATE_DSGN'=>1,
                  );
$result[] = array(
                  'CAPTION'=>t('Border Style'),
                  'TYPE'=>'combo',
                  'PROP'=>'borderStyle',
                  'VALUES'=>array ('sbsNone', 'sbsSingle', 'sbsSunken'),
                  );
$result[] = array(
                  'CAPTION'=>t('Align'),
                  'TYPE'=>'combo',
                  'PROP'=>'alignment',
                  'VALUES'=>array('taLeftJustify', 'taRightJustify', 'taCenter'),
                  );
$result[] = array(
                  'CAPTION'=>t('Transparent'),
                  'TYPE'=>'check',
                  'PROP'=>'transparent',
                  );
$result[] = array(
                  'CAPTION'=>t('Word Wrap'),
                  'TYPE'=>'check',
                  'PROP'=>'wordWrap',
                  );
				  
PropertiesList::add ('Bevel', &$result);
PropertiesList::add ('Drag', &$result);

$result[] = array(
                  'CAPTION'=>t('Hint'),
                  'TYPE'=>'text',
                  'PROP'=>'hint',
                  );
$result[] = array(
                  'CAPTION'=>t('Show Accel Char'),
                  'TYPE'=>'check',
                  'PROP'=>'ShowAccelChar',
                  'ADD_GROUP'=>true,
                  );
$result[] = array(
                  'CAPTION'=>t('Drag Mode'),
                  'TYPE'=>'combo',
                  'PROP'=>'dragMode',
                  'VALUES'=>array('dmManual', 'dmAutomatic'),
                  );

return $result;