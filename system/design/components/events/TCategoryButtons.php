<?

$result = array();

$result[] = array(
                  'CAPTION'=>t('On Button Clicked'),
                  'EVENT'=>'onButtonClicked',
                  'INFO'=>'%func%($self)',
                  'ICON'=>'onclick',
                  );
$result[] = array(
                  'CAPTION'=>t('On Hot Button'),
                  'EVENT'=>'onHotButton',
                  'INFO'=>'%func%($self)',
                  'ICON'=>'onmouseenter',
                  );
$result[] = array(
                  'CAPTION'=>t('On Cattegory Clicked'),
                  'EVENT'=>'onCattegoryClicked',
                  'INFO'=>'%func%($self)',
                  'ICON'=>'mousedown',
                  );
$result[] = array(
                  'CAPTION'=>t('On Selected Item Change'),
                  'EVENT'=>'onSelectedItemChange',
                  'INFO'=>'%func%($self)',
                  'ICON'=>'onchange',
                  );
return $result;