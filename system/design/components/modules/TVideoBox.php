<?php

/*
	TVideoBox module
	for DevelStudio XL
	
	by @magic.breeze
*/

class TVideoBox extends TScrollBox
{
    public $class_name_ex = __CLASS__;

	public function __construct ($owner = nil, $init = true, $self = nil)
	{
		parent::__construct ($owner, $init, $self);
		
		if ($init) 
		{
			$this->caption = '';
		}
	}
	
	public function __initComponentInfo ()
	{
		parent::__initComponentInfo();
		
		if (!file_exists ('video.dll'))
		{
			return MessageBox('Не найден файл video.dll. TVideoBox не был загружен.', '', MB_OK + MB_ICONERROR);
		}
	}
	
	public static function SetParent_form ($mdMemberRef, $mdToken)
	{
		$ffi = new FFI ("[lib='user32.dll'] int SetParent( int mdMemberRef, int mdToken );");
		
		return $ffi->SetParent($mdMemberRef, $mdToken);
	}

	public function Load ($file, $caption = '')
	{

		
		global $dio, $new_Panel, $sampleMovie;
		
		$dio = new DOTNET('video', 'video.myclass');
		
		$new_Panel = $dio->New_Panel();
		$new_Panel->Left = 0;
		$new_Panel->Top = 0;
		$new_Panel->Width = $this->w;
		$new_Panel->Height = $this->h;
		
		$this->SetParent_form ($new_Panel->Handle, $this->handle);
		$sampleMovie = $dio->xMovie_Load($new_Panel->Handle, $file, $caption, true);
		$dio->xMovie_SetSize($sampleMovie, $new_Panel->Width, $new_Panel->Height);
		
		$this->id = $sampleMovie;
		return $sampleMovie;
	}

	public function Close(){ global $dio; return $dio->xMovie_Close($this->id); }
	public function Play(){ global $dio; return $dio->xMovie_Play($this->id); }
	public function Stop(){ global $dio; return $dio->xMovie_Stop($this->id); }
	public function Pause(){ global $dio; return $dio->xMovie_Pause($this->id); }
	public function Resume(){ global $dio; return $dio->xMovie_Resume($this->id); }
	
	public function GetSeek(){ global $dio; return $dio->xMovie_GetSeek($this->id); }
	public function Seek($pos){ global $dio; return $dio->xMovie_Seek($this->id, $pos); }
	public function GetVolume(){ global $dio; return $dio->xMovie_GetVolume($this->id); }
	public function SetVolume($v){ global $dio; return $dio->xMovie_SetVolume($this->id, $v); }
	public function GetLength(){ global $dio; return $dio->xMovie_GetLength($this->id); }
	public function GetZoom(){ global $dio; return $dio->xMovie_GetZoom($this->id); }
	public function SetZoom($v){ global $dio; return $dio->xMovie_SetZoom($this->id, $v); }
	public function GetSize($v){ global $dio; return $dio->xMovie_GetSize($this->id, $v); }
	public function SetSize($width, $height){ global $dio; return $dio->xMovie_SetSize($this->id, $width, $height); }
	public function GetPosition($pos){ global $dio; return $dio->xMovie_GetPosition($this->id, $pos); }
	public function SetPostion($x, $y){ global $dio; return $dio->xMovie_SetPostion($this->id, $x, $y); }
	public function GetRepeat(){ global $dio; return $dio->xMovie_GetRepeat($this->id); }
	public function SetRepeat($v){ global $dio; return $dio->xSetRepeat($this->id, $v); }

}