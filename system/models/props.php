<?

class PropertiesList
{

	public static function add ($prop, &$result, $ignoreList = null)
	{
		$ignoreList = (array) $ignoreList;
		
		switch ($prop)
		{
			case 'Items':

				$result[] = array(
					'CAPTION' => t('items'),
					'PROP' => 'items',
					'CLASS' => 'TStrings',
				);
		
				$result[] = array(
					'CAPTION' => t('items'),
					'PROP' => 'lines',
				);
				
				$result[] = array('CAPTION' => t('Items count'), 'PROP' => 'items->count');
				$result[] = array('CAPTION' => t('Items lines'), 'PROP' => 'items->lines');
				$result[] = array('CAPTION' => t('Items selected'), 'PROP' => 'items->selected');
				$result[] = array('CAPTION' => t('List'), 'PROP' => 'items->text');
				$result[] = array('CAPTION' => t('Item Index'), 'PROP' => 'items->itemIndex');
				$result[] = array('CAPTION' => t('Items strings'), 'PROP' => 'items->strings');
				
			break;
			
			case 'Text':
			
				$result[] = array(
					'CAPTION' => t('List'),
					'TYPE' => 'text',
					'PROP' => 'text',
				);
				
			break;
			
			case 'ItemIndex':
			case 2:
			
				$result[] = array(
					'CAPTION'=>t('Item Index'),
					'TYPE'=>'number',
					'PROP'=>'itemIndex',
				);
				
			break;
			
			case 'ItemHeight':
			case 3:
			
				$result[] = array(
				  'CAPTION'=>t('Item Height'),
				  'TYPE'=>'number',
				  'PROP'=>'itemHeight',
				  );
				  
			break;
			
			case 'ReadOnly':
			case 4:
			
				$result[] = array(
					  'CAPTION'=>t('Read Only'),
					  'TYPE'=>'check',
					  'PROP'=>'readOnly',
				);
				
			break;
			
			case 'Font':
			case 5:

				$result[] = array(
					  'CAPTION' => t('font'),
					  'TYPE' => 'font',
					  'PROP' => 'font',
					  'CLASS' => 'TFont',
					);
					
				if (!in_array('ParentFont', $ignoreList))
					$result[] = array(
						  'CAPTION' => t('Parent Font'),
						  'TYPE' => 'check',
						  'PROP' => 'parentFont',
						);
				if (!in_array('FontColor', $ignoreList))
					$result[] = array('CAPTION' => t('Font color'), 'TYPE'=>'color', 'PROP' => 'font->color');
				
				$result[] = array('CAPTION' => t('Font size'), 'TYPE' => 'number', 'PROP' => 'font->size');
				$result[] = array('CAPTION' => t('Font height'), 'TYPE' => 'number', 'PROP' => 'font->height');
				$result[] = array('CAPTION' => t('Font pitch'), 'TYPE' => 'combo', 'PROP' => 'font->pitch', 'VALUES'=>array('fpDefault','fpVariable', 'fpFixed'));
				$result[] = array('CAPTION' => t('Font orientation'), 'TYPE' => 'number', 'PROP' => 'font->orientation');

				$result[] = array('CAPTION' => t('Font style'), 'PROP' => 'font->style');
				$result[] = array('CAPTION' => t('Font name'), 'PROP' => 'font->name');
				$result[] = array('CAPTION' => t('Font charset'), 'PROP' => 'font->charset');
				
			break;

			
			case 'Default':
			case 6:
			
				$result[] = array('CAPTION' => t('Handle'), 'PROP' => 'handle');
				$result[] = array('CAPTION' => t('Self'), 'PROP' => 'self');
				$result[] = array('CAPTION' => t('Class Name'), 'PROP' => 'className');
				$result[] = array('CAPTION' => t('Class Name'), 'PROP' => 'class_name');
				$result[] = array('CAPTION' => t('Class Name Ex'), 'PROP' => 'class_name_ex');
				$result[] = array('CAPTION' => t('Owner'), 'PROP' => 'owner');
				$result[] = array('CAPTION' => t('Parent'), 'PROP' => 'parent');
				$result[] = array('CAPTION' => t('Tag'), 'PROP' => 'tag');
				
			break;
			
			case 'DefaultVisual':
			case 7:
		
				$result[] = array(
						  'CAPTION' => t('Align'),
						  'TYPE' => 'combo',
						  'PROP' => 'align',
						  'VALUES' => array('alNone', 'alTop', 'alBottom', 'alLeft', 'alRight', 'alClient', 'alCustom'),
						   'ADD_GROUP' => true
						);
				$result[] = array(
									  'CAPTION'=>t('Align With Margins'),
									  'TYPE'=>'check',
									  'PROP'=>'alignWithMargins',
									  'ADD_GROUP'=>true,
									  );
				$result[] = array(
								  'CAPTION' => t('Cursor'),
								  'TYPE' => 'combo',
								  'PROP' => 'cursor',
								  'VALUES' => $GLOBALS['cursors_meta'],
								  'ADD_GROUP' => true,
								  );

				$result[] = array(
								  'CAPTION' => t('Sizes and position'),
								  'TYPE' => 'sizes',
								  'PROP' => 'anchors',
								  'ADD_GROUP' => true,
								  );
								  
				if (!in_array('Enabled', $ignoreList))
					$result[] = array(
									  'CAPTION'=>t('Enabled'),
									  'TYPE'=>'check',
									  'PROP'=>'aenabled',
									  'REAL_PROP'=>'enabled',
									  'ADD_GROUP'=>true,
									  );
				
				$result[] = array(
								  'CAPTION'=>t('visible'),
								  'TYPE'=>'check',
								  'PROP'=>'avisible',
								  'REAL_PROP'=>'visible',
								  'ADD_GROUP'=>true,
								  );
				$result[] = array('CAPTION' => t('Help Keyword'), 'PROP' => 'helpKeyword');
				$result[] = array('CAPTION' => t('Help Type'), 'PROP' => 'helpType');
				$result[] = array('CAPTION' => t('Help Context'), 'PROP' => 'helpContext');
				
				$result[] = array('CAPTION' => t('p_Left'), 'PROP' => 'x','TYPE' => 'number', 'ADD_GROUP' => true, 'UPDATE_DSGN' => true);
				$result[] = array('CAPTION' => t('p_Top'), 'PROP' => 'y','TYPE' => 'number', 'ADD_GROUP' => true, 'UPDATE_DSGN' => true);
				$result[] = array('CAPTION' => t('Width'), 'PROP' => 'w','TYPE' => 'number', 'ADD_GROUP' => true, 'UPDATE_DSGN' => true);
				$result[] = array('CAPTION' => t('Height'), 'PROP' => 'h','TYPE' => 'number', 'ADD_GROUP' => true, 'UPDATE_DSGN' => true);
				
			break;
			
			case 'DefaultForm':
			case 8:
			
				$result[] = array(
					  'CAPTION'=>t('Transparent Color'),
					  'TYPE'=>'check',
					  'PROP'=>'transparentColor',
					  'ADD_GROUP'=>true,
					  );
					  
				$result[] = array(
					  'CAPTION'=>t('Transparent Color Value'),
					  'TYPE'=>'color',
					  'PROP'=>'transparentColorValue',
					  'ADD_GROUP'=>true,
					  );
					  
				$result[] = array('CAPTION'=>t('Form Style'),'PROP'=>'formStyle');
				$result[] = array('CAPTION'=>t('Position'),'PROP'=>'position');
				$result[] = array('CAPTION'=>t('Window State'),'PROP'=>'windowState');
				
				$result[] = array('CAPTION'=>t('Properties'),'TYPE'=>'form','PROP'=>'fmFormProperties','ADD_GROUP'=>true);
				  
				$result[] = array(
					  'CAPTION' => t('Cursor'),
					  'TYPE' => 'combo',
					  'PROP' => 'cursor',
					  'VALUES' => $GLOBALS['cursors_meta'],
					  'ADD_GROUP' => true,
					  );
					  
				$result[] = array('CAPTION'=>t('Width'), 'PROP'=>'clientWidth','TYPE'=>'number','ADD_GROUP'=>true);
				$result[] = array('CAPTION'=>t('Height'), 'PROP'=>'clientHeight','TYPE'=>'number','ADD_GROUP'=>true);

				$result[] = array('CAPTION'=>t('Real Width'), 'PROP'=>'w','ADD_GROUP'=>true);
				$result[] = array('CAPTION'=>t('Real Height'), 'PROP'=>'h','ADD_GROUP'=>true);
				
			break;
			
			case 'Hint':
			case 9:
			  
				$result[] = array(
								  'CAPTION'=>t('Hint'),
								  'TYPE'=>'text',
								  'PROP'=>'hint',
								  );
								  
				$result[] = array(
								  'CAPTION'=>t('Show Hint'),
								  'TYPE'=>'check',
								  'PROP'=>'showHint',
								  );
				
				if (!in_array('ParentShowHint', $ignoreList))
				{
					$result[] = array(
									  'CAPTION'=>t('Parent Show Hint'),
									  'TYPE'=>'check',
									  'PROP'=>'parentShowHint',
									  );
				}
			break;
			
			
			case 'Bevel':
			case 10:
			
				$result[] = array(
						  'CAPTION'=>t('Bevel Inner'),
						  'TYPE'=>'combo',
						  'PROP'=>'bevelInner',
						  'VALUES'=>array('bvNone', 'bvLowered', 'bvRaised', 'bvSpace'),
						  );
						  
				$result[] = array(
						  'CAPTION'=>t('Bevel Kind'),
						  'TYPE'=>'combo',
						  'PROP'=>'bevelKind',
						  'VALUES'=>array('bkNone', 'bkTile', 'bkSoft', 'bkFlat'),
						  );

				$result[] = array(
						  'CAPTION'=>t('Bevel Outer'),
						  'TYPE'=>'combo',
						  'PROP'=>'bevelOuter',
						  'VALUES'=>array('bvNone', 'bvLowered', 'bvRaised', 'bvSpace'),
						  );
				$result[] = array(
						  'CAPTION'=>t('Bevel Width'),
						  'TYPE'=>'number',
						  'PROP'=>'bevelWidth',
						  );
				$result[] = array(
						  'CAPTION'=>t('Bevel Edges'),
						  'TYPE'=>'list',
						  'VALUES'=>array ('beLeft', 'beRight', 'beBottom', 'beTop'),
						  'PROP'=>'bevelEdges',
						  );				  
			break;
			
			case 'DoubleBuffered':
			case 'DoubleBuffer':
			case 11:
			
				$result[] = array(
					  'CAPTION'=>t('Double Buffered'),
					  'TYPE'=>'check',
					  'PROP'=>'doubleBuffered',
					  );
					 
				if (!in_array('ParentDoubleBuffered', $ignoreList))
				{
					$result[] = array(
					  'CAPTION' => t('Parent Double Buffered'),
					  'TYPE' => 'check',
					  'PROP' => 'parentDoubleBuffered',
					);
				}
				
			break;
			
			case 'Control':
			case 12:
			
				$result[] = array('CAPTION'=>t('Active Control'), 'PROP'=>'activeControl');
				$result[] = array('CAPTION'=>t('Control Index'),'PROP'=>'controlIndex');
				$result[] = array('CAPTION'=>t('Control List'), 'PROP'=>'controlList');
				$result[] = array('CAPTION'=>t('Component Links'), 'PROP'=>'componentLinks');
				$result[] = array('CAPTION'=>t('Component List'),'PROP'=>'componentList');
				
				
			break;
			
			case 'PopupMenu':
			case 13:
			
				$result[] = array('CAPTION'=>t('Popup Menu'),'PROP'=>'popupMenu');
				// $result[] = array('CAPTION'=>t('Popup Mode'),'PROP'=>'popupMode','TYPE'=>'combo','VALUES'=>array('pmNone', 'pmAuto', 'pmExplicit'));
				
			break;
			
			case 'Caption':
			case 14:
			
				$result[] = array(
					  'CAPTION'=>t('caption'),
					  'TYPE'=>'text',
					  'PROP'=>'caption',
				 );
				 
			break;
			
			case 'Ctl3D':
			case 15:
				
				$result[] = array(
					  'CAPTION'=>t('Ctl3D'),
					  'TYPE'=>'check',
					  'PROP'=>'ctl3D',
				);
				
				if (!in_array('ParentCtl3D', $ignoreList))
				{
					$result[] = array(
						  'CAPTION'=>t('Parent Ctl3D'),
						  'TYPE'=>'check',
						  'PROP'=>'parentCtl3D',
					);
				}
				
			break;
			
			case 'ItemHeight':
			case 16:
			
				$result[] = array(
					  'CAPTION'=>t('Item Height'),
					  'TYPE'=>'number',
					  'PROP'=>'itemHeight',
					  );
			
			break;
			
			case 'MarginLeft':
			case 17:
			
				$result[] = array(
				  'CAPTION'=>t('Margin Left'),
				  'TYPE'=>'number',
				  'PROP'=> 'marginLeft',
				  );
								  
			break;
			
			case 'Color':
			case 18:
			
				$result[] = array(
					  'CAPTION'=>t('Color'),
					  'TYPE'=>'color',
					  'PROP'=>'color',
					  );
			
			if (!in_array('ParentColor', $ignoreList))
			{
				$result[] = array(
					  'CAPTION'=>t('Parent Color'),
					  'TYPE'=>'check',
					  'PROP'=>'parentColor',
					  );
			}
			
			break;
			
			case 'Colors':
			case 19:
			
				$result[] = array(
					  'CAPTION'=>t('Two Color'),
					  'TYPE'=>'color',
					  'PROP'=>'twoColor',
					  );
					  
				$result[] = array(
				  'CAPTION'=>t('Two Font Color'),
				  'TYPE'=>'color',
				  'PROP'=>'twoFontColor',
				);
								  
			break;
			
			case 'BorderSelected':
			case 20:
				
				$result[] = array(
				  'CAPTION'=>t('Border Selected'),
				  'TYPE'=>'check',
				  'PROP'=>'borderSelected',
				  );
			
			break;
			
			case 'Columns':
			case 21:
			
				$result[] = array(
					  'CAPTION'=>t('Columns'),
					  'TYPE'=>'number',
					  'PROP'=>'columns',
					  );
					  
			break;
			
			case 'Style':
			case 22:
			
				$result[] = array(
					  'CAPTION'=>t('Style'),
					  'TYPE'=>'combo',
					  'PROP'=>'style',
					  'VALUES'=>array('lbStandard', 'lbOwnerDrawFixed', 'lbOwnerDrawVariable', 'lbVirtual', 'lbVirtualOwnerDraw'),
					  );
					  
			break;
			
			case 'ScrollWidth':
			case 23:
			
				$result[] = array(
					  'CAPTION'=>t('Scroll Width'),
					  'TYPE'=>'number',
					  'PROP'=>'scrollWidth',
					  );
					  
			break;
			
			case 'BorderStyle':
			case 24:
			
				$result[] = array(
					  'CAPTION'=>t('Border Style'),
					  'TYPE'=>'combo',
					  'PROP'=>'borderStyle',
					  'VALUES'=>array('bsNone', 'bsSingle'),
					  );
					  
			break;
			
			case 'Tab':
			case 25:
			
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
					  
			break;
			
			case 'TabWidth':
			case 26:
			
				$result[] = array(
				  'CAPTION'=>t('Tab Width'),
				  'TYPE'=>'number',
				  'PROP'=>'tabWidth',
				  );
				  
			break;
			
			case 'Alignment':
			case 27:
			
				$result[] = array(
					  'CAPTION'=>t('Align'),
					  'TYPE'=>'combo',
					  'PROP'=>'alignment',
					  'VALUES'=>array('taLeftJustify', 'taRightJustify', 'taCenter'),
					  );
					  
			break;
			
			case 'AutoComplete':
			case 28:
			
				$result[] = array(
					  'CAPTION'=>t('Auto Complete'),
					  'TYPE'=>'check',
					  'PROP'=>'autoComplete',
					  );
					  
				$result[] = array(
					  'CAPTION'=>t('Auto Complete Delay'),
					  'TYPE'=>'number',
					  'PROP'=>'autoCompleteDelay',
					  );
					  
			break;
			
			case 'Drag':
			case 29:
			
				/* $result[] = array(
					  'CAPTION' => t('Drag Cursor'),
					  'TYPE' => 'combo',
					  'PROP' => 'dragCursor',
					  'VALUES' => $GLOBALS['cursors_meta'],
					  'ADD_GROUP' => true,
					  );
				*/
				
				$result[] = array(
					  'CAPTION'=>t('Drag Kind'),
					  'TYPE'=>'combo',
					  'PROP'=>'dragKind',
					  'VALUES'=>array('dkDrag', 'dkDock'),
					  'ADD_GROUP'=>true,
				);
				
				$result[] = array(
					  'CAPTION'=>t('Drag Mode'),
					  'TYPE'=>'combo',
					  'PROP'=>'dragMode',
					  'VALUES'=>array('dmManual', 'dmAutomatic'),
					  'ADD_GROUP'=>true,
				);
				
			break;
			
			case 'ExtendedSelect':
			case 30:
			
				$result[] = array(
					  'CAPTION'=>t('Extended Select'),
					  'TYPE'=>'check',
					  'PROP'=>'extendedSelect',
					  );
					  
			break;
			
			case 'IntregralHeight':
			case 31:
			
				$result[] = array(
					  'CAPTION'=>t('Integral Height'),
					  'TYPE'=>'check',
					  'PROP'=>'intergralHeight',
					  );
			
			break;
			
			case 'Sorted':
			case 32:
			
				$result[] = array(
					  'CAPTION'=>t('Sorted'),
					  'TYPE'=>'check',
					  'PROP'=>'sorted',
					  );
					  
			break;
			
			
			case 'Scaled':
			case 33:
			
				$result[] = array(
					  'CAPTION'=>t('Scaled'),
					  'TYPE'=>'check',
					  'PROP'=>'scaled',
					  );
					  
			break;
			
			case 'PrintScale':
			case 33:
				
				$result[] = array(
				  'CAPTION'=>t('Print Scale'),
				  'TYPE'=>'combo',
				  'PROP'=>'printScale',
				  'VALUES'=>array('poNone', 'poPrintToFit', 'poProportional'),
				  'ADD_GROUP'=>true,
				  );
				
			break;
			
			case 'PixelsPerInch':
			case 34:
			
				$result[] = array(
				  'CAPTION'=>t('Pixels Per Inch'),
				  'TYPE'=>'number',
				  'PROP'=>'pixelsPerInch',
				  );
				  
			break;
			
			case 'DefaultMonitor':
			case 35:
			
				$result[] = array(
				  'CAPTION'=>t('Default Monitor'),
				  'TYPE'=>'combo',
				  'PROP'=>'defaultMonitor',
				  'VALUES'=>array('dmActiveForm', 'dmDesktop', 'dmMainForm', 'dmPrimary'),
				  'ADD_GROUP'=>true,
				  );
				  
			break;
			
			case 'Constraints':
			case 36:

				$result[] = array('CAPTION'=>t('Constraints'),'PROP'=>'constraints', 'CLASS'=>'TSizeConstraints');
				
				$result[] = array('CAPTION'=>t('Min Width'),'PROP'=>'constraints->minWidth');    
				$result[] = array('CAPTION'=>t('Max Width'),'PROP'=>'constraints->minWidth');
				
				$result[] = array('CAPTION'=>t('Min Height'),'PROP'=>'constraints->minHeight');
				$result[] = array('CAPTION'=>t('Max Height'),'PROP'=>'constraints->maxHeight');

			break;
			
			case 'DockSite':
			case 37:
			
				$result[] = array(
				  'CAPTION'=>t('Dock Site'),
				  'TYPE'=>'check',
				  'PROP'=>'dockSite',
				  );
				  
			break;
			
			case 'TransparentColor':
			case 38:
			
				$result[] = array(
					  'CAPTION'=>t('Transparent Color'),
					  'TYPE'=>'check',
					  'PROP'=>'transparentColor',
					  'ADD_GROUP'=>true,
					  );
					  
				$result[] = array(
					  'CAPTION'=>t('Transparent Color Value'),
					  'TYPE'=>'color',
					  'PROP'=>'transparentColorValue',
					  'ADD_GROUP'=>true,
					  );
					  
			break;
			
			case 'ModalResult':
			case 39:
			
				$result[] = array('CAPTION'=>t('Modal result'),'PROP'=>'modalResult');
				
			break;
			
			case 'AlignWithMargins':
			case 40:
			
				$result[] = array(
								'CAPTION'=>t('Align With Margins'),
								'TYPE'=>'check',
								'PROP'=>'alignWithMargins'
							);
			break;
			
			case 'FullRepaint':
			case 41:
			
				$result[] = array(
								'CAPTION'=>t('Full Repaint'),
								'TYPE'=>'check',
								'PROP'=>'fullRepaint'
							);
			break;
			
			case 'SQUALL':
			case 42:
					
				$result[] = array(
								  'CAPTION'=>t('File name'),
								  'TYPE'=>'files',
								  'EXT'=>array('wav','mp3','mp2','ogg','wave'),
								  'RECURSIVE'=>true,
								  'PROP'=>'fileName',
								  );
				$result[] = array(
								  'CAPTION'=>t('Volume').' (0-100%)',
								  'TYPE'=>'number',
								  'PROP'=>'volume',
								  );
				$result[] = array(
								  'CAPTION'=>t('Loop'),
								  'TYPE'=>'check',
								  'PROP'=>'loop',
								  );
				$result[] = array(
								  'CAPTION'=>t('Panorama'). ' (0-100)',
								  'TYPE'=>'number',
								  'PROP'=>'pan',
								  );
				$result[] = array(
								  'CAPTION'=>t('Frequency').' (0, 100-100000)',
								  'TYPE'=>'number',
								  'PROP'=>'frequency',
								  );

				$result[] = array(
								  'CAPTION'=>t('Position').' (0-100%)',
								  'TYPE'=>'number',
								  'PROP'=>'positionPr',
								  );

				$result[] = array(
								  'CAPTION'=>t('Pause'),
								  'TYPE'=>'',
								  'PROP'=>'pause',
								  );

				$result[] = array(
								  'CAPTION'=>t('Length'),
								  'TYPE'=>'',
								  'PROP'=>'length',
								  );

				$result[] = array(
								  'CAPTION'=>t('Length (Milliseconds)'),
								  'TYPE'=>'',
								  'PROP'=>'lengthMs',
								  );
				$result[] = array(
								  'CAPTION'=>t('Position'),
								  'TYPE'=>'',
								  'PROP'=>'position',
								  );

				$result[] = array(
								  'CAPTION'=>t('Position (Milliseconds)'),
								  'TYPE'=>'',
								  'PROP'=>'positionMs',
								  );

				$result[] = array(
								  'CAPTION'=>t('Status'),
								  'TYPE'=>'',
								  'PROP'=>'status',
								  );

				$result[] = array(
								  'CAPTION'=>t('Fragment'). ' (array[start,end])',
								  'TYPE'=>'',
								  'PROP'=>'fragment',
								  );

				$result[] = array(
								  'CAPTION'=>t('Fragment (Milliseconds)'). ' (array[start,end])',
								  'TYPE'=>'',
								  'PROP'=>'fragmentMs',
								  );

				$result[] = array(
								  'CAPTION'=>t('Play on start'),
								  'TYPE'=>'check',
								  'PROP'=>'playOnStart',
								  );

			break;
			
			case 'Volume':
			case 43:
			
			break;
			
			case 'GutterFont':
			case 44:

				$result[] = array(
					  'CAPTION' => t('font'),
					  'TYPE' => 'font',
					  'PROP' => 'gutter->font',
					  'CLASS' => 'TFont',
					  'IS_GUTTER'=>true,
					);

				$result[] = array('CAPTION' => t('Font color'), 'TYPE'=>'color', 'PROP' => 'gutter->font->color', 'IS_GUTTER'=>true);
				$result[] = array('CAPTION' => t('Font size'), 'TYPE' => 'number', 'PROP' => 'gutter->font->size', 'IS_GUTTER'=>true);
				$result[] = array('CAPTION' => t('Font height'), 'TYPE' => 'number', 'PROP' => 'gutter->font->height', 'IS_GUTTER'=>true);
				$result[] = array('CAPTION' => t('Font pitch'), 'TYPE' => 'combo', 'PROP' => 'gutter->font->pitch', 'VALUES'=>array('fpDefault','fpVariable', 'fpFixed'), 'IS_GUTTER'=>true);
				$result[] = array('CAPTION' => t('Font orientation'), 'TYPE' => 'number', 'PROP' => 'gutter->font->orientation', 'IS_GUTTER'=>true);
				
				
				$result[] = array('CAPTION' => t('Font style'), 'PROP' => 'gutter->font->style');
				$result[] = array('CAPTION' => t('Font name'), 'PROP' => 'gutter->font->name');
				$result[] = array('CAPTION' => t('Font charset'), 'PROP' => 'gutter->font->charset');
				
			break;
		}
	}
	
	static function addArray ($array, &$result)
	{
		foreach ((array) $array as $i => $k)
			self::add ($i, &$result, $k);
			
	}
}