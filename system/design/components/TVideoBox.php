<?

$result = array();

$result['GROUP']   = 'system';
$result['CLASS']   = basenameNoExt(__FILE__);
$result['CAPTION'] = t('TVideoBox_Caption');
$result['SORT']    = 450;
$result['NAME']    = 'videoBox';
$result['WINCONTROL'] = true;

$result['DLLS'] = array('video.dll', 'xMovie.dll');
$result['W'] = 20;
$result['H'] = 15;

return $result;