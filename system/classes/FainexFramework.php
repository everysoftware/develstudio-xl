<?php

/*
	Fainex Framework
	Copyright © 2018 Podvirnyy Nikita (KRypt0n_)

	This program is free software: you can redistribute it and/or modify
	it under the terms of the GNU General Public License as published by
	the Free Software Foundation, either version 3 of the License, or
	(at your option) any later version.

	This program is distributed in the hope that it will be useful,
	but WITHOUT ANY WARRANTY; without even the implied warranty of
	MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
	GNU General Public License for more details.

	You should have received a copy of the GNU General Public License
	along with this program.  If not, see <https://www.gnu.org/licenses/>.

	and

	Enfesto Studio Group license
	https://vk.com/topic-113350174_36400959

	-----------------------

	Contacts:

	Email: <suimin.tu.mu.ga.mi@gmail.com>
	VK:    vk.com/technomindlp
		   vk.com/hphp_convertation
*/

# --------------------------------------> Constants

$screen = new TForm;

$screen->borderStyle = bsNone;
$screen->windowState = wsMaximized;

$screen->show ();

define ('clLight',           16119285);
define ('clLight2',          15790320);
define ('clBackgroundLight', 16777215);
define ('clDarkGray',        2763306);

define ('clLightBlue',       16744448);
define ('clLightBlue2',      15496704);
define ('clLightBlue3',      14643200);

define ('SCREEN_WIDTH',  $screen->width);
define ('SCREEN_HEIGHT', $screen->height);

$screen->hide ();
$screen->free ();

# --------------------------------------> Head

function SetObjectProperties (&$object, $properties)
{
	if (is_array ($properties))
		foreach ($properties as $varName => $property)
		{
			if (is_array ($property))
				foreach ($property as $propertyName => $propertyValue)
				{
					if (is_array ($propertyValue))
						foreach ($propertyValue as $propertyName2 => $propertyValue2)
							$object->$varName->$propertyName->propertyName2 = $propertyValue2;
					
					else $object->$varName->$propertyName = $propertyValue;
				}

			else $object->$varName = $property;
		}
}

# --------------------------------------> Body -> Buttons

class FButton
{
	public $shape;
	public $label;

	public function __construct ($parent, $properties = array (), $style = 1)
	{
		$style = (int) $style;

		$this->shape = new TShape ($parent);
		$this->label = new TLabel ($parent);
		
		$this->shape->parent = $parent;
		$this->label->parent = $parent;
		
		$this->label->autoSize = false;
		$this->label->toFront ();

		$GLOBALS[$this->label->self] = $this->shape->self;

		SetObjectProperties ($this, array (
			'label' => array
			(
				'alignment' => taCenter,
				'layout'    => tlCenter,
				
				'onMouseEnter' => function ($self)
				{
					_c($GLOBALS[$self])->brushColor = clLight;
				},
				
				'onMouseLeave' => function ($self)
				{
					_c($GLOBALS[$self])->brushColor = clLight2;
				},
				
				'onMouseDown' => function ($self)
				{
					_c($GLOBALS[$self])->brushColor = clBackgroundLight;
				},
				
				'onMouseUp' => function ($self)
				{
					_c($GLOBALS[$self])->brushColor = clLight2;
				},
				
				'font' => array
				(
					'color' => clDarkGray
				)
			),
			
			'shape' => array
			(
				'brushColor' => clLight2,
				'penColor'   => $style == 1 ? clLight2 : clLightBlue
			)
		));

		SetObjectProperties ($this, $properties);
	}

	public function remove ()
	{
		unset ($GLOBALS[$this->label->self]);

		$this->shape->free ();
		$this->label->free ();

		unset ($this->shape, $this->label);
	}
}

class FInvertedButton extends FButton
{
	public function __construct ($parent, $properties = array ())
	{
		$this->shape = new TShape ($parent);
		$this->label = new TLabel ($parent);
		
		$this->shape->parent = $parent;
		$this->label->parent = $parent;
		
		$this->label->autoSize = false;
		$this->label->toFront ();

		$GLOBALS[$this->label->self] = $this->shape->self;

		SetObjectProperties ($this, array (
			'label' => array
			(
				'alignment' => taCenter,
				'layout'    => tlCenter,
				
				'onMouseEnter' => function ($self)
				{
					_c($GLOBALS[$self])->brushColor = clLight;
				},
				
				'onMouseLeave' => function ($self)
				{
					_c($GLOBALS[$self])->brushColor = clBackgroundLight;
				},
				
				'onMouseDown' => function ($self)
				{
					_c($GLOBALS[$self])->brushColor = clLight2;
				},
				
				'onMouseUp' => function ($self)
				{
					_c($GLOBALS[$self])->brushColor = clBackgroundLight;
				},
				
				'font' => array
				(
					'color' => clDarkGray
				)
			),
			
			'shape' => array
			(
				'brushColor' => clBackgroundLight,
				'penColor'   => clLight
			)
		));

		SetObjectProperties ($this, $properties);
	}
}

class FFillButton
{
	public $shape;
	public $label;
	public $collusion;

	public function __construct ($parent, $properties = array ())
	{
		$this->shape = new TShape ($parent);
		$this->label = new TLabel ($parent);
		
		$this->shape->parent = $parent;
		$this->label->parent = $parent;
		
		$this->label->autoSize = false;
		$this->label->toFront ();

		$this->collusion = new FCollusion ($parent);
		$this->collusion->parent = $parent;

		$GLOBALS[$this->label->self] = $this->collusion;

		SetObjectProperties ($this, array (
			'label' => array
			(
				'alignment' => taCenter,
				'layout'    => tlCenter,
				
				'onMouseEnter' => function ($self)
				{
					$self = _c($self);
					
					$GLOBALS[$self->self]->collusion (array (
						'x' => $self->x,
						'y' => $self->y,
						'w' => $self->w,
						'h' => $self->h
					));
					
					$self->toFront ();
				},
				
				'onMouseLeave' => function ($self)
				{
					$self = _c($self);
					
					$GLOBALS[$self->self]->collusion (array (
						'x' => $self->x,
						'y' => $self->y + $self->h,
						'w' => $self->w,
						'h' => 0
					));
					
					$self->toFront ();
				},
				
				'font' => array
				(
					'color' => clDarkGray
				)
			),
			
			'shape' => array
			(
				'brushColor' => clBackgroundLight,
				'penColor'   => clLightBlue
			)
		));

		SetObjectProperties ($this, $properties);
	}

	public function remove ()
	{
		unset ($GLOBALS[$this->label->self]);

		$this->shape->free ();
		$this->label->free ();

		$this->collusion->remove ();

		unset ($this->shape, $this->label, $this->collusion);
	}
}

# --------------------------------------> Body -> Selectors & informers

class FCheckbox
{
	public $shape;
	public $label;
	
	public function __construct ($parent, $properties = array (), $style = 1)
	{
		$style = (int) $style;

		$this->shape = new TShape ($parent);
		$this->label = new TLabel ($parent);
		
		$this->shape->parent = $parent;
		$this->label->parent = $parent;
		
		$this->label->autoSize = false;
		$this->label->toFront ();
		
		$GLOBALS[$this->shape->self] = false;
		
		SetObjectProperties ($this, array (
			'label' => array
			(
				'layout' => tlCenter,
				
				'font' => array
				(
					'color' => clDarkGray
				)
			),
			
			'shape' => array
			(
				'brushColor' => clBackgroundLight,
				'penColor'   => ($style == 1 ? clLight : clLightBlue),
				
				'onMouseEnter' => function ($self)
				{
					if (!$GLOBALS[$self])
						_c($self)->brushColor = clLight;
				},
				
				'onMouseLeave' => function ($self)
				{
					if (!$GLOBALS[$self])
						_c($self)->brushColor = clBackgroundLight;
				},
				
				'onMouseDown' => function ($self)
				{
					if (!$GLOBALS[$self])
					{
						_c($self)->brushColor = clLightBlue;
						
						$GLOBALS[$self] = true;
					}
					
					else
					{
						_c($self)->brushColor = clBackgroundLight;
						
						$GLOBALS[$self] = false;
					}
				}
			)
		));
		
		SetObjectProperties ($this, $properties);
	}
	
	public function checked ($position = null)
	{
		if ($position === null)
			return $GLOBALS[$this->shape->self];
		
		else
		{
			$position = (bool) $position;
			$GLOBALS[$this->shape->self] = $position;
			
			if ($position)
				$this->shape->brushColor = clLightBlue;
			
			else $this->shape->brushColor = clBackgroundLight;
		}
	}
	
	public function remove ()
	{
		unset ($GLOBALS[$this->shape->self]);
		
		$this->shape->free ();
		$this->label->free ();
		
		unset ($this->shape, $this->label);
	}
}

class FCircleCheckbox extends FCheckbox
{
	public function __construct ($parent, $properties = array (), $style = 1)
	{
		$style = (int) $style;

		$this->shape = new TShape ($parent);
		$this->label = new TLabel ($parent);
		
		$this->shape->parent = $parent;
		$this->label->parent = $parent;

		$this->shape->shape = stCircle;
		
		$this->label->autoSize = false;
		$this->label->toFront ();
		
		$GLOBALS[$this->shape->self] = false;
		
		SetObjectProperties ($this, array (
			'label' => array
			(
				'layout' => tlCenter,
				
				'font' => array
				(
					'color' => clDarkGray
				)
			),
			
			'shape' => array
			(
				'brushColor' => clBackgroundLight,
				'penColor'   => ($style == 1 ? clLight : clLightBlue),
				
				'onMouseEnter' => function ($self)
				{
					if (!$GLOBALS[$self])
						_c($self)->brushColor = clLight;
				},
				
				'onMouseLeave' => function ($self)
				{
					if (!$GLOBALS[$self])
						_c($self)->brushColor = clBackgroundLight;
				},
				
				'onMouseDown' => function ($self)
				{
					if (!$GLOBALS[$self])
					{
						_c($self)->brushColor = clLightBlue;
						
						$GLOBALS[$self] = true;
					}
					
					else
					{
						_c($self)->brushColor = clBackgroundLight;
						
						$GLOBALS[$self] = false;
					}
				}
			)
		));
		
		SetObjectProperties ($this, $properties);
	}
}

class FProgress
{
	public $background;
	public $progress;
	
	public function __construct ($parent, $properties = array (), $style = 1)
	{
		$this->background = new TShape ($parent);
		$this->progress   = new TShape ($parent);
		
		$this->background->parent = $parent;
		$this->progress->parent   = $parent;
		
		$this->background->brushColor = clLight;
		$this->background->penColor   = ($style == 1) ? clLight2 : clLightBlue;
		
		$this->progress->brushColor = clLightBlue;
		$this->progress->penColor   = ($style == 1) ? clLight2 : clLightBlue;
		
		SetObjectProperties ($this, $properties);
		
		$this->progress->hint     = 'off';
		$this->progress->showHint = false;
		
		$bgx = $this->background->x;
		$nx  = $this->background->x + $this->background->w - 64;
		
		$code = '$obj = _c('. $this->progress->self .');
		
		if ($obj->hint == "on")
		{
			if ($obj->x == '. $bgx .')
				resize::resize_object ($obj, array ("w" => 64, "x" => '. $nx .'));
			
			else resize::resize_object ($obj, array ("w" => 64, "x" => '. $bgx .'));
		}';
		
		setTimer (1000, $code);
	}
	
	public function progress ($progress = null)
	{
		$n = $this->background->w / 100;
		
		if ($progress === null)
		{
			$k = round ($this->progress->w / $n);
			
			if ($k < 0)
				$k = 0;
			
			elseif ($k > 100)
				$k = 100;
				
			return $k;
		}
		
		else
		{
			$this->progress->w = $n * $progress;
			
			if ($this->progress->w < 0)
				$this->progress->w = 0;
			
			elseif ($this->progress->w > $this->background->w)
				$this->progress->w = $this->background->w;
		}
	}
	
	public function wait ($state = true)
	{
		$this->progress->hint = ($state == true) ? 'on' : 'off';

		if (!$state)
			resize::resize_object ($this->progress, array (
				'w' => 0,
				'x' => $this->background->x
			));
	}
	
	public function remove ()
	{
		$this->background->free ();
		$this->progress->free ();
		
		unset ($this->background, $this->progress);
	}
}

# --------------------------------------> Body -> Text & edits

class FEdit
{
	public $edit;
	public $collusion;
	
	public function __construct ($parent, $properties = array (), $collusion = null, $collusionSpeed = 0.1)
	{
		$this->edit = new TEdit ($parent);
		$this->edit->parent = $parent;
		
		SetObjectProperties ($this->edit, array (
			'borderStyle' => bsNone,
			
			'color' => clLight,
			
			'font' => array
			(
				'name'  => 'Segoe UI Light',
				'color' => clDarkGray,
				'size'  => 10
			),

			'marginLeft'  => 6,
			'marginRight' => 6
		));
		
		SetObjectProperties ($this, $properties);
		
		$this->collusion = $collusion;
		
		if ($this->collusion !== null)
		{
			$this->collusion->x = $this->edit->x + $this->edit->w / 2;
			$this->collusion->y = $this->edit->y + $this->edit->h;
			$this->collusion->w = 0;
			$this->collusion->h = 0;
			
			$GLOBALS[$this->edit->self] = array ($this->collusion, $collusionSpeed, array (
				array
				(
					'y' => $this->edit->y + $this->edit->h,
					'x' => $this->edit->x,
					'w' => $this->edit->w,
					'h' => 2
				),
				
				array
				(
					'y' => $this->edit->y + $this->edit->h,
					'x' => $this->edit->x + $this->edit->w / 2,
					'w' => 0,
					'h' => 0
				)
			));
			
			SetObjectProperties ($this->edit, array (
				'onMouseEnter' => function ($self)
				{
					$GLOBALS[$self][0]->collusion ($GLOBALS[$self][2][0], $GLOBALS[$self][1]);
				},
				
				'onMouseLeave' => function ($self)
				{
					$GLOBALS[$self][0]->collusion ($GLOBALS[$self][2][1], $GLOBALS[$self][1]);
				}
			));
		}
		
		SetObjectProperties ($this, $properties);
	}
	
	public function remove ()
	{
		unset ($GLOBALS[$this->edit->self]);
		
		if ($this->collusion)
			$this->collusion->remove ();
		
		$this->edit->free ();
		
		unset ($this->edit, $this->collusion);
	}
}

class FMemo
{
	public $memo;
	public $collusion;
	
	public function __construct ($parent, $properties = array (), $collusion = null, $collusionSpeed = 0.1)
	{
		$this->memo = new TMemo ($parent);
		$this->memo->parent = $parent;
		
		SetObjectProperties ($this->memo, array (
			'scrollBars'  => ssVertical,
			'borderStyle' => bsNone,
			
			'color' => clLight,
			
			'font' => array
			(
				'name'  => 'Segoe UI Light',
				'color' => clDarkGray
			)
		));
		
		SetObjectProperties ($this, $properties);
		
		$this->collusion = $collusion;
		
		if ($this->collusion !== null)
		{
			$this->collusion->x = $this->memo->x + $this->memo->w / 2;
			$this->collusion->y = $this->memo->y + $this->memo->h;
			$this->collusion->w = 0;
			$this->collusion->h = 0;
			
			$GLOBALS[$this->memo->self] = array ($this->collusion, $collusionSpeed, array (
				array
				(
					'y' => $this->memo->y + $this->memo->h,
					'x' => $this->memo->x,
					'w' => $this->memo->w,
					'h' => 2
				),
				
				array
				(
					'y' => $this->memo->y + $this->memo->h,
					'x' => $this->memo->x + $this->memo->w / 2,
					'w' => 0,
					'h' => 0
				)
			));
			
			SetObjectProperties ($this->memo, array (
				'onMouseEnter' => function ($self)
				{
					$GLOBALS[$self][0]->collusion ($GLOBALS[$self][2][0], $GLOBALS[$self][1]);
				},
				
				'onMouseLeave' => function ($self)
				{
					$GLOBALS[$self][0]->collusion ($GLOBALS[$self][2][1], $GLOBALS[$self][1]);
				}
			));
		}
		
		SetObjectProperties ($this, $properties);
	}
	
	public function remove ()
	{
		unset ($GLOBALS[$this->memo->self]);
		
		if ($this->collusion)
			$this->collusion->remove ();
		
		$this->memo->free ();
		
		unset ($this->memo, $this->collusion);
	}
}

class FSyntaxEdit
{
	public $edit;
	
	public function __construct ($parent, $properties = array (), $syntax = false)
	{
		$this->edit = new TSynEdit ($parent);
		$this->edit->parent = $parent;
		
		gui_readStr ($this->edit->self, 'object TSynEdit
			Gutter.Color = '. clLight2 .'
			Gutter.BorderColor = '. clLightBlue .'
			Gutter.LeftOffset = 6
			Gutter.RightOffset = 6
			Gutter.Font.Color = '. clDarkGray .'
			Gutter.Font.Size = 10
		end');
		
		if ($syntax)
		{
			switch (end (explode ('.', $syntax)))
			{
				case 'json':
					$colors = json_decode (file_get_contents ($syntax), true);
				break;
				
				case 'xml':
					$colors = simplexml_load_file ($syntax);
					
					$colors = json_decode (json_encode ($colors), true);
				break;
				
				case 'ini': 
					$ini = new TIniFileEx ($syntax);
					
					$colors = $ini->arr;
				break;
			}

			$hi = new TSynPHPSyn ($parent);
			
			$hi->name = 'SynPHPSyn';
			$hi->loadFromArray ($colors);
			
			gui_readstr ($this->edit->self,
				'object '. $this->edit->name .': TSynEdit
					Highlighter = '. $parent .'.SynPHPSyn
				end'
			);
		}
		
		SetObjectProperties ($this->edit, array (
			'scrollBars'  => ssVertical,
			'borderStyle' => bsNone,
			
			'wordWrap' => true,
			'wantTabs' => true,
			
			'showLineNumbers' => true,
			'alwaysShowCaret' => true,
			
			'color' => clLight,
			
			'font' => array
			(
				'color' => clDarkGray
			)
		));
		
		SetObjectProperties ($this->edit, $properties);
	}
	
	public function remove ()
	{
		$this->edit->free ();
		
		unset ($this->edit);
	}
}

class FLabel
{
	public $label;
	
	public function __construct ($parent, $properties = array ())
	{
		$this->label = new TLabel ($parent);
		$this->label->parent = $parent;
		
		$this->label->autoSize = false;
		$this->label->toFront ();
		
		SetObjectProperties ($this->label, array (
			'font' => array
			(
				'color' => clDarkGray,
				'name'  => 'Segoe UI Light',
				'size'  => 10
			)
		));
		
		SetObjectProperties ($this->label, $properties);
	}
	
	public function remove ()
	{
		unset ($GLOBALS[$this->label->self]['form']);
		
		$this->label->free ();
		
		unset ($this->label);
	}
}

# --------------------------------------> Body -> Items & menus

class FList
{
	public $box;
	public $items;
	
	public function __construct ($parent, $items = array (), $properties = array ())
	{
		$this->box = new TScrollBox ($parent);
		$this->box->parent = $parent;
		
		$this->box->borderStyle = bsNone;
		$this->box->color       = clLight;
		
		SetObjectProperties ($this, $properties);
		
		$y = 0;
		
		foreach ($items as $name => $itemSettings)
		{
			$e = 0;
			
			if ($itemSettings['icon'])
			{
				$icon = $itemSettings['icon'];
				unset ($itemSettings['icon']);
				
				$i = new TMImage ($this->box);
				$i->parent = $this->box;
				
				$i->x = 8;
				$i->y = $y;
				$i->w = $itemSettings['h'];
				$i->h = $itemSettings['h'];
				
				$i->stretch = true;
				
				$i->loadFromFile ($icon);
				
				$e = $itemSettings['h'];
			}
			
			$btn = new FButton ($this->box, $itemSettings);
			
			SetObjectProperties ($btn, array (
				'shape' => array
				(
					'x' => 0 + $e,
					'y' => $y,
					'w' => $this->box->w - $e,
					'h' => $itemSettings['h']
				),
				
				'label' => array
				(
					'x' => 0 + $e,
					'y' => $y,
					'w' => $this->box->w - $e,
					'h' => $itemSettings['h'],
					
					'alignment' => taLeftJustify,
					'caption'   => '  '. $name
				)
			));
			
			$this->items[$name] = $btn;
			
			$y += $itemSettings['h'];
		}
		
		$lbl = new TLabel ($this->box);
		$lbl->parent = $this->box;
		
		$lbl->x = 0;
		$lbl->y = $y;
		$lbl->h = 8;
		
		SetObjectProperties ($this, $properties);
		
		if (!$this->box->h)
			$this->box->h = $y + 8;
	}
	
	public function remove ()
	{
		$this->box->free ();
		
		foreach ($this->items as $name => $object)
			$object->remove ();

		unset ($this->box, $this->items);
	}
}

class FVerticalMenu
{
	public $shape;
	public $items;
	public $collusion;
	
	public function __construct ($parent, $items = array (), $properties = array (), $step = 0)
	{
		$this->shape = new TShape ($parent);
		$this->shape->parent = $parent;
		
		$this->shape->brushColor = clLight;
		$this->shape->penColor   = clLight;
		
		$this->collusion = new FCollusion ($parent);
		
		SetObjectProperties ($this, $properties);
		
		$y = $this->shape->y;
		
		foreach ($items as $name => $block)
		{
			$btn = new FButton ($parent, $properties);
			
			SetObjectProperties ($btn, array (
				'shape' => array
				(
					'x' => $this->shape->x,
					'y' => $y,
					'w' => $this->shape->w,
					'h' => $block['h']
				),
				
				'label' => array
				(
					'x' => $this->shape->x,
					'y' => $y,
					'w' => $this->shape->w,
					'h' => $block['h'],
					
					'caption' => $name,
					
					'hint' => base64_encode (serialize (array (
						'parent'    => $block['parent'],
						'collusion' => $this->collusion,
						'mainPrnt'  => $this->shape->self,
						'step'      => $step
					))),
					
					'showHint' => false,
					
					'onClick' => function ($self)
					{
						$self = _c($self);
						
						$data = unserialize (base64_decode ($self->hint));
						
						$mainPrnt = _c($data['mainPrnt']);
						
						$data['parent']->x = $mainPrnt->x + $mainPrnt->w + $data['step'];
						$data['parent']->y = $mainPrnt->y;
						
						$data['parent']->toFront ();
						
						$data['collusion']->collusion (array (
							'x' => $self->x,
							'y' => $self->y,
							'w' => 2,
							'h' => $self->h
						));
					}
				)
			));
			
			$this->items[$name] = $btn;
			
			$y += $block['h'];
		}
		
		SetObjectProperties ($this, $properties);
		
		if (!$this->shape->h)
			$this->shape->h = $y;
	}
	
	public function remove ()
	{
		$this->shape->free ();
		
		$this->collusion->remove ();

		foreach ($this->items as $name => $object)
			$object->remove ();
		
		unset ($this->shape, $this->items, $this->collusion);
	}
}

class FHorizontalMenu extends FVerticalMenu
{
	public function __construct ($parent, $items = array (), $properties = array (), $step = 0)
	{
		$this->shape = new TShape ($parent);
		$this->shape->parent = $parent;
		
		$this->shape->brushColor = clLight;
		$this->shape->penColor   = clLight;
		
		$this->collusion = new FCollusion ($parent);
		
		SetObjectProperties ($this, $properties);
		
		$x = $this->shape->x;
		
		foreach ($items as $name => $block)
		{
			$btn = new FButton ($parent, $properties);
			
			SetObjectProperties ($btn, array (
				'shape' => array
				(
					'x' => $x,
					'y' => $this->shape->y,
					'w' => $block['w'],
					'h' => $this->shape->h
				),
				
				'label' => array
				(
					'x' => $x,
					'y' => $this->shape->y,
					'w' => $block['w'],
					'h' => $this->shape->h,
					
					'caption' => $name,
					
					'hint' => base64_encode (serialize (array (
						'parent'    => $block['parent'],
						'collusion' => $this->collusion,
						'mainPrnt'  => $this->shape->self,
						'step'      => $step
					))),
					
					'showHint' => false,
					
					'onClick' => function ($self)
					{
						$self = _c($self);
						
						$data = unserialize (base64_decode ($self->hint));
						
						$mainPrnt = _c($data['mainPrnt']);
						
						$data['parent']->x = $mainPrnt->x;
						$data['parent']->y = $mainPrnt->y + $mainPrnt->h + $data['step'];
						
						$data['parent']->toFront ();
						
						$data['collusion']->collusion (array (
							'x' => $self->x,
							'y' => $self->y + $self->h - 2,
							'w' => $self->w,
							'h' => 2
						));
					}
				)
			));
			
			$this->items[$name] = $btn;
			
			$x += $block['w'];
		}
		
		SetObjectProperties ($this, $properties);
		
		if (!$this->shape->w)
			$this->shape->w = $x;
	}
}

# --------------------------------------> Body -> Applications

class FHeadMenu
{
	public $caption;
	public $close;
	public $hide;
	
	public function __construct ($parent, $caption, $applicationMode = 1, $xPos = 0)
	{
		$this->caption = new FLabel ($parent, array (
			'x' => 0,
			'y' => 0,
			'w' => $parent->width,
			'h' => 24,
			
			'transparent' => false,
			'color'       => clLight2,
			
			'layout'  => tlCenter,
			'caption' => '  '. $caption,
			
			'onMouseDown' => function ($self, $button, $shift, $x, $y)
			{
				$GLOBALS[$self]['coords'] = array ($x, $y);
				
				$GLOBALS[$self]['form']->alphaBlendValue = 245;
			},
			
			'onMouseUp' => function ($self)
			{
				$GLOBALS[$self]['coords'] = '';
				
				$GLOBALS[$self]['form']->alphaBlendValue = 250;
			},
			
			'onMouseMove' => function ($self, $shift, $x, $y)
			{
				if ($GLOBALS[$self]['coords'])
				{
					$form = $GLOBALS[$self]['form'];
					
					$form->x += $x - $GLOBALS[$self]['coords'][0];
					$form->y += $y - $GLOBALS[$self]['coords'][1];
				}
			}
		));

		$GLOBALS[$this->caption->label->self]['form'] = $parent;
		
		if ($applicationMode != 0)
		{
			if ($applicationMode == 1)
				$closeFunc = function ()
				{
					application_terminate ();
				};
				
			else $closeFunc = function ($self)
			{
				_c(_c($self)->hint)->hide ();
			};
				
			$this->close = new FButton ($parent, array (
				'shape' => array
				(
					'x' => $parent->width - 24 - $xPos,
					'y' => 0,
					'w' => 24,
					'h' => 24
				),
				
				'label' => array
				(
					'x' => $parent->width - 24 - $xPos,
					'y' => 0,
					'w' => 24,
					'h' => 24,
					
					'font' => array
					(
						'name' => 'Segoe UI Bold',
						'size' => 10
					),
					
					'hint'     => $parent->self,
					'showHint' => false,
					
					'caption' => 'x',
					
					'onClick' => $closeFunc
				)
			));
			
			$this->hide = new FButton ($parent, array (
				'shape' => array
				(
					'x' => $parent->width - 48 - $xPos,
					'y' => 0,
					'w' => 24,
					'h' => 24
				),
				
				'label' => array
				(
					'x' => $parent->width - 48 - $xPos,
					'y' => 0,
					'w' => 24,
					'h' => 24,
					
					'font' => array
					(
						'name' => 'Segoe UI Bold',
						'size' => 8
					),
					
					'caption' => '_',
					
					'onClick' => function ()
					{
						application_minimize ();
					}
				)
			));
		}
	}
	
	public function remove ()
	{
		unset ($GLOBALS[$this->caption->label->self]);

		$this->close->remove ();
		$this->hide->remove ();
		$this->caption->remove ();
		
		unset ($this->close, $this->hide, $this->caption);
	}
}

class FForm
{
	public $form;
	public $top;
	public $menu;
	public $shape;
	
	public function __construct ($form, $caption = 'Form Caption', $xPos = 0, $w = 640, $h = 480, $items = null, $properties = array (), $applicationMode = 1)
	{
		$form->w = $w;
		$form->h = $h;
		
		$form->borderStyle = bsNone;
		$form->position    = poScreenCenter;
		$form->windowState = wsNormal;
		
		$form->screenSnap   = true;
		$form->doubleBuffer = true;
		
		$form->alphaBlend = true;
		$form->alphaBlendValue = 250;
		
		$form->color = clBackgroundLight;
		
		$this->form = $form;
		
		$this->top = new FHeadMenu ($form, $caption, $applicationMode, $xPos);
		
		# They need FMenuItems component, but this component very strong ;D
		# Ok ok, be in second update

		/*if (is_array ($items))
		{
			$this->shape = new TShape ($form);
			$this->shape->parent = $form;
			
			$this->shape->x = 0;
			$this->shape->y = 24;
			$this->shape->w = $form->w;
			$this->shape->h = 24;
			
			$this->shape->brushColor = clLight;
			$this->shape->penColor   = clLight;
			
			$x = 0;
			
			foreach ($items as $name => $configs)
			{
				$this->menu = new FMenuItems ($form, $configs['items'], array (
					'shape' => array
					(
						'x' => $x,
						'y' => 24,
						'w' => $configs['button_w'],
						'h' => 24
					),

					'label' => array
					(
						'x' => $x,
						'y' => 24,
						'w' => $configs['button_w'],
						'h' => 24,

						'caption' => $name
					),

					'menu' => array
					(
						'w' => $configs['menu_w']
					)
				));
				
				$x += $configs['button_w'];
			}
		}*/
		
		SetObjectProperties ($this, $properties);
	}
	
	public function remove ()
	{
		$this->shape->free ();
		$this->top->remove ();
		
		if ($this->menu)
			$this->menu->remove ();
		
		unset ($this->top, $this->menu, $this->shape);
	}
}

# --------------------------------------> Body -> Notifications

class FMessage
{
	public $form;
	public $caption;
	public $text;
	public $hide;
	
	public function __construct ($caption = 'Notification', $properties = array ())
	{
		$this->form = new TForm ();
		
		$this->form->borderStyle = bsNone;
		$this->form->formStyle   = fsStayOnTop;
		$this->form->position    = poScreenCenter;
		$this->form->windowState = wsNormal;
		
		$this->form->w = 400;
		$this->form->h = 200;
		
		$this->form->color = clLight;
		
		$this->caption = new FLabel ($this->form, array (
			'x' => 24,
			'y' => 32,
			'w' => $this->form->width - 40,
			'h' => 36,
			
			'font' => array
			(
				'size' => 20
			)
		));
		
		$this->text = new FLabel ($this->form, array (
			'x' => 24,
			'y' => 72,
			'w' => $this->form->width - 32,
			'h' => $this->form->height - 120,
			
			'wordWrap' => true
		));
		
		$this->hide = new FButton ($this->form, array (
			'shape' => array
			(
				'x' => 16,
				'y' => $this->form->height - 40,
				'w' => 72,
				'h' => 24
			),
			
			'label' => array
			(
				'x' => 16,
				'y' => $this->form->height - 40,
				'w' => 72,
				'h' => 24,
				
				'caption' => 'Close',
				
				'hint'     => $this->form->self,
				'showHint' => false,
				
				'onClick' => function ($self)
				{
					_c(_c($self)->hint)->hide ();
				}
			),
		));
		
		SetObjectProperties ($this, $properties);
		
		$this->form->x = round (SCREEN_WIDTH / 2 - $this->form->width / 2);
		$this->form->y = round (SCREEN_HEIGHT / 2 - $this->form->height / 2);
		
		$this->form = new FForm ($this->form, $caption, 0, $this->form->w, $this->form->h, null, array (), 0);
	}
	
	public function show ($caption, $text)
	{
		$this->caption->label->caption = $caption;
		$this->text->label->caption    = $text;
		
		$this->form->form->show ();
	}
	
	public function hide ()
	{
		$this->form->form->hide ();
	}
	
	public function remove ()
	{
		$this->caption->remove ();
		$this->text->remove ();
		$this->hide->remove ();
		
		$this->form->hide ();
		$this->form->remove ();
		
		unset ($this->caption, $this->text, $this->form, $this->hide);
	}
}

class FNotification
{
	public $form;
	public $caption;
	public $text;
	public $shapeLeftCount;
	public $hide;
	
	public function __construct ($properties = array ())
	{
		$this->form = new TForm ();
		
		$this->form->borderStyle = bsNone;
		$this->form->formStyle   = fsStayOnTop;
		$this->form->windowState = wsNormal;
		
		$this->form->x = SCREEN_WIDTH;
		$this->form->y = 16;
		$this->form->w = 408;
		$this->form->h = 112;
		
		$this->form->color = clLight;
		
		$this->shapeLeftCount = new TShape ($this->form);
		$this->shapeLeftCount->parent = $this->form;
		
		$this->shapeLeftCount->x = 0;
		$this->shapeLeftCount->y = 0;
		$this->shapeLeftCount->w = 4;
		$this->shapeLeftCount->h = $this->form->height;
		
		$this->shapeLeftCount->brushColor = clLightBlue;
		$this->shapeLeftCount->penColor   = clLightBlue;
		
		$this->caption = new FLabel ($this->form, array (
			'x' => 24,
			'y' => 8,
			'w' => $this->form->width - 40,
			'h' => 36,
			
			'font' => array
			(
				'size' => 16
			)
		));
		
		$this->text = new FLabel ($this->form, array (
			'x' => 24,
			'y' => 44,
			'w' => $this->form->width - 32,
			'h' => $this->form->height,
			
			'wordWrap' => true
		));
		
		$this->hide = new FButton ($this->form, array (
			'shape' => array
			(
				'x' => $this->form->width - 32,
				'y' => 8,
				'w' => 24,
				'h' => 24
			),
			
			'label' => array
			(
				'x' => $this->form->width - 32,
				'y' => 8,
				'w' => 24,
				'h' => 24,
				
				'caption' => 'x',
				
				'hint'     => $this->form->self,
				'showHint' => false,
				
				'onClick' => function ($self)
				{
					$form = _c(_c($self)->hint);
					
					resize::resize_object ($form, array (
						'x' => SCREEN_WIDTH
					));
					
					setTimeout (100, '_c('. $form->self .')->hide ();');
				}
			),
		));
		
		SetObjectProperties ($this, $properties);
	}
	
	public function show ($caption, $text)
	{
		$this->form->show ();
		
		$this->caption->label->caption = $caption;
		$this->text->label->caption    = $text;
		
		resize::resize_object ($this->form, array (
			'x' => SCREEN_WIDTH - $this->form->width - 16,
			'y' => 16
		));
	}
	
	public function hide ()
	{
		resize::resize_object ($this->form, array (
			'x' => SCREEN_WIDTH
		));
		
		setTimeout (100, '_c('. $this->form->self .')->hide ();');
	}
	
	public function remove ()
	{
		$this->caption->remove ();
		$this->text->remove ();
		$this->hide->remove ();
		
		$this->form->close ();
		$this->shapeLeftCount->free ();
		
		unset ($this->caption, $this->text, $this->form, $this->shapeLeftCount, $this->hide);
	}
}

# --------------------------------------> Body -> Other

class FCollusion
{
	public $shape;

	public function __construct ($parent, $properties = array (
		'w' => 0,
		'h' => 0
	))
	{
		$this->shape = new TShape ($parent);
		$this->shape->parent = $parent;
		
		SetObjectProperties ($this->shape, array (
			'brushColor' => clLightBlue,
			'penColor'   => clLightBlue
		));

		SetObjectProperties ($this->shape, $properties);
	}

	public function collusion ($coords, $speed = null)
	{
		$this->shape->toFront ();
		
		resize::resize_object ($this->shape, $coords, $speed);
	}

	public function remove ()
	{
		$this->shape->free ();

		unset ($this->shape);
	}
}

?>
