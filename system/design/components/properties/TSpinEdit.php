<?

$result = array();

$result[] = array('CAPTION'=>t('Associate'), 'PROP'=>'associate');

PropertiesList::add('Drag', &$result);
PropertiesList::add('Font', &$result);
PropertiesList::add('Color', &$result);

$result[] = array(
                  'CAPTION'=>t('Read Only'),
                  'TYPE'=>'check',
                  'PROP'=>'readOnly',
                  );
$result[] = array(
                  'CAPTION'=>t('Auto Size'),
                  'TYPE'=>'check',
                  'PROP'=>'autoSize',
                  );
$result[] = array(
                  'CAPTION'=>t('Auto Select'),
                  'TYPE'=>'check',
                  'PROP'=>'autoSelect',
                  );
                  
$result[] = array(
                  'CAPTION'=>t('Increment'),
                  'TYPE'=>'number',
                  'PROP'=>'increment',
                  );
                  
$result[] = array(
                  'CAPTION'=>t('Minimum'),
                  'TYPE'=>'number',
                  'PROP'=>'minValue',
                  );

$result[] = array(
                  'CAPTION'=>t('Maximum'),
                  'TYPE'=>'number',
                  'PROP'=>'maxValue',
                  );
$result[] = array(
                  'CAPTION'=>t('Max Length'),
                  'TYPE'=>'number',
                  'PROP'=>'maxLength',
                  );
$result[] = array(
                  'CAPTION'=>t('Value'),
                  'TYPE'=>'number',
                  'PROP'=>'value',
                  );
$result[] = array(
                  'CAPTION'=>t('Editor Enabled'),
                  'TYPE'=>'check',
                  'PROP'=>'editorEnabled',
                  );
PropertiesList::add('Hint', &$result);

PropertiesList::add('Tab', &$result);
PropertiesList::add('Ctl3D', &$result);

$result[] = array(
                  'CAPTION'=>t('Cursor'),
                  'TYPE'=>'combo',
                  'PROP'=>'cursor',
                  'VALUES'=>$GLOBALS['cursors_meta'],
                  'ADD_GROUP'=>true,
                  );
$result[] = array(
                  'CAPTION'=>t('Sizes and position'),
                  'TYPE'=>'sizes',
                  'PROP'=>'',
                  'ADD_GROUP'=>true,
                  );
$result[] = array(
                  'CAPTION'=>t('Enabled'),
                  'TYPE'=>'check',
                  'PROP'=>'enabled',
                  'REAL_PROP'=>'aenabled',
                  'ADD_GROUP'=>true,
                  );
$result[] = array(
                  'CAPTION'=>t('visible'),
                  'TYPE'=>'check',
                  'PROP'=>'visible',
                  'REAL_PROP'=>'avisible',
                  'ADD_GROUP'=>true,
                  );

$result[] = array('CAPTION'=>t('p_Left'), 'PROP'=>'x','TYPE'=>'number','ADD_GROUP'=>true);
$result[] = array('CAPTION'=>t('p_Top'), 'PROP'=>'y','TYPE'=>'number','ADD_GROUP'=>true);
$result[] = array('CAPTION'=>t('Width'), 'PROP'=>'w','TYPE'=>'number','ADD_GROUP'=>true);
$result[] = array('CAPTION'=>t('Height'), 'PROP'=>'h','TYPE'=>'number','ADD_GROUP'=>true);

return $result;