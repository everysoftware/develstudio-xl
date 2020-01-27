<?

$result = array();

PropertiesList::add('DefaultVisual', &$result);

$result[] = array(
                  'CAPTION'=>t('caption'),
                  'TYPE'=>'text',
                  'PROP'=>'caption',
                  );
				  
PropertiesList::add ('Font', &$result, array('FontColor'));

$result[] = array(
                  'CAPTION'=>t('Use as').' "'.t('Cancel').'"',
                  'TYPE'=>'check',
                  'PROP'=>'cancel',
                  );
$result[] = array(
                  'CAPTION'=>t('Focused'),
                  'TYPE'=>'check',
                  'PROP'=>'default',
                  );
			  
$result[] = array(
                  'CAPTION'=>t('modal_result'),
                  'TYPE'=>'combo',
                  'PROP'=>'modalResult',
                  'VALUES'=>array(
                                  mrNone=>'mrNone',
                                  mrOk=>'mrOk',
                                  mrCancel=>'mrCancel',
                                  mrAbort=>'mrAbort',
                                  mrRetry=>'mrRetry',
                                  mrIgnore=>'mrIgnore',
                                  mrYes=>'mrYes',
                                  mrNo=>'mrNo',
                                  mrAll=>'mrAll',
                                  mrNoToAll=>'mrNoToAll',
                                  mrYesToAll=>'mrYesToAll'
                                  ),
                  );
PropertiesList::add('Hint', &$result);	
PropertiesList::add('Tab', &$result);	
PropertiesList::add('Drag', &$result);	
return $result;