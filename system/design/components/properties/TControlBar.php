<?

$result = array();

PropertiesList::add('DefaultVisual', &$result);
				  
$result[] = array(
                  'CAPTION'=>t('Auto Size'),
                  'TYPE'=>'check',
                  'PROP'=>'autoSize',
                  );
				  
PropertiesList::add('Color', &$result);			
	  


$result[] = array(
                  'CAPTION'=>t('Dock Site'),
                  'TYPE'=>'check',
                  'PROP'=>'dockSite',
                  );
$result[] = array(
                  'CAPTION'=>t('Auto Dock'),
                  'TYPE'=>'check',
                  'PROP'=>'autoDock',
                  );
				  
PropertiesList::add('Drag', &$result);	

PropertiesList::add('Bevel', &$result);
				  
PropertiesList::add('Ctl3D', &$result);	
				  
PropertiesList::add('Hint', &$result);

PropertiesList::add('Control', &$result);
  
$result[] = array(
                  'CAPTION'=>t('Border Width'),
                  'TYPE'=>'number',
                  'PROP'=>'borderWidth',
                  );
				  
$result[] = array(
                  'CAPTION'=>t('Parent Background'),
                  'TYPE'=>'check',
                  'PROP'=>'parentBackground',
                  );
				  
$result[] = array(
                  'CAPTION'=>t('Row Size'),
                  'TYPE'=>'number',
                  'PROP'=>'rowSize',
                  );
				  
$result[] = array(
                  'CAPTION'=>t('Row Snap'),
                  'TYPE'=>'check',
                  'PROP'=>'rowSnap',
                  );

return $result;