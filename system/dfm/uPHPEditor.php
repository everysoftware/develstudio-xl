<?

// Тёмная тема
$darkTheme = false;
$memo = c('fmPHPEditor->memo');

$memo->gutter->color = $memo->color;
$memo->selectedColor->foreground = 0;
$memo->selectedColor->background = 16766637;
$memo->font->size = 10;

class evfmPHPEditorMEMO 
{
    public static function onDblClick($self)
	{
        $w = c('fmPHPEditor->panelActions')->w;
        if ($w < 35) 
			return;
        
        $action = myActions::getAction(action_Simple::getLine());
		
        if ($action)
            action_Simple::openDialog($action['DIALOG'], $action);
    }
    
    public static function onMouseDown($self)
	{
        $action = myActions::getAction(action_Simple::getLine());
        
        if ($action)
		{
            c('fmPHPEditor.info')->caption = $action['TEXT'];
            c('fmPHPEditor.action_image')->loadPicture($action['ICON']);
            c('fmPHPEditor.desc')->caption = myActions::getInline($action);
        } else {
            c('fmPHPEditor.info')->caption = '';
            c('fmPHPEditor.desc')->caption = '';
            c('fmPHPEditor.action_image')->picture->clear();
        }
    }
    
    
    public static function onKeyPress($self)
	{
        self::onMouseDown($self);
    }
    
    public static function onKeyUp($self)
	{
        self::onMouseDown($self);
    }
    
    public static function onClick($self)
	{
        self::onMouseDown($self);
    }
}

// $memo->font->name = 'Consolas';

$memo->activeLineColor = $darkTheme ? 4144959 : 15790320;

class ev_fmPHPEditor_btn_new 
{
    public static function onClick($self)
	{ 
		c('fmPHPEditor->memo')->text = ''; 
	}
	
}


class ev_fmPHPEditor_btn_open 
{
    public static function onClick($self)
	{
		if (($file = returnFile()) !== false)
			c('fmPHPEditor.memo')->loadFromFile($file);
    }
}


class ev_fmPHPEditor_btn_save 
{
    public static function onClick($self)
	{
        $dlg = new TSaveDialog;
        //$dlg->filter = 'PHP Script (.php)|*.php';
        $dlg->filter = DLG_FILTER_ALL;
		
        if ($dlg->execute()){
            
            $fileName = $dlg->fileName;
            if (!fileExt($fileName)) 
				$fileName .= '.php';
            
            file_p_contents($fileName, c('fmPHPEditor->memo')->text);   
        }
        
        $dlg->free();
    }
}


class ev_fmPHPEditor_btn_find {
	
    public static function onClick() {

		c('fmReplaceDialog')->show();
		c('fmReplaceDialog->findText')->setFocus();
    }
}

class ev_fmPHPEditor_it_find {
    
    public static function onClick($self) {
		
         ev_fmPHPEditor_btn_find::onClick();
    }
}


class ev_fmPHPEditor_btn_undo {
   public static function onClick($self){
        c('fmPHPEditor->memo')->undo();
    }
}

class ev_fmPHPEditor_btn_redo {
    public static function onClick($self){
        c('fmPHPEditor->memo')->redo();
    }
}

class ev_fmPHPEditor_it_selectall {
    public static function onClick($self){
         c('fmPHPEditor->memo')->selectAll();
    }
}

class ev_fmPHPEditor_it_cut {
    public static function onClick($self){
         c('fmPHPEditor->memo')->cutToClipboard();
    }
}

class ev_fmPHPEditor_it_copy {
    public static function onClick($self){
		if (($layout = TWinAPI::GetKeyboardLayout()) != 'RUS')
			TWinAPI::SetKeyboardLayout('RUS');
		
         c('fmPHPEditor->memo')->copyToClipboard();
		 if ($layout != 'RUS')
			TWinAPI::SetKeyboardLayout($layout);
    }
}

class ev_fmPHPEditor_it_paste {
    public static function onClick($self){
        c('fmPHPEditor->memo')->pasteFromClipboard();
    }
}

class ev_fmPHPEditor_saveEvent 
{
    public static function onClick($self)
	{
		if ( !c('fmPHPEditor')->visible )
			return;
		
		global $myEvents;

		myComplete::saveCode();
		eventEngine::setEvent($myEvents->getSelectedObject(), c('fmPHPEditor')->event, c('fmPHPEditor->memo')->text);
		c('fmPHPEditor')->lastText = c('fmPHPEditor->memo')->text;
		
		// myHistory::go();
		
		c('fmPHPEditor->btn_cancel')->enabled = false;
	}
}


class ev_fmPHPEditor_exit 
{
    public static function onClick($self)
	{
		if ( !c('fmPHPEditor')->visible )
			return;
		
		if (trim(c('fmPHPEditor')->lastText) != trim(c('fmPHPEditor->memo')->text))
		{
			if (($res = MessageBox(t('All data will be lost. Do you want to save the event?'), '', MB_YESNOCANCEL + MB_ICONQUESTION)) == mrCancel)
				return;
			
			c('fmPHPEditor')->modalResult = ($res == mrYes) ? mrOk : mrCancel;
			
		} else {
			c('fmPHPEditor')->modalResult = mrCancel;
		}
		
		c('fmPHPEditor')->hide();
		
	}
}

class ev_fmPHPEditor_btn_options {
    public static function onClick($self){
        
        c('fmPHPEditor->SynPHPSyn')->saveToArray($arr);
        $arr['main']['color'] = c('fmPHPEditor->memo')->color;
		
        if (c('fmEditorSettings')->showModal() != mrOk)
		{
			ev_fmEditorSettings::loadArray($arr);
            // c('fmPHPEditor->SynPHPSyn')->loadFromArray($arr);
            // c('fmPHPEditor->memo')->color = $color;
        }
    }
}

/* Форматирование кода */
class ev_fmPHPEditor_btn_format 
{
    public static function onClick ($self)
	{
        if(!Formatter::checkInternet())
		{
			MessageBox (t("No internet connection."), t("Formating code"), MB_OK + MB_ICONERROR);
			return;
		}
        
        $code = trim (c("fmPHPEditor->memo")->text);
        
		if (MessageBox(t('Are you sure you want to format code?'), t('Formating code'), MB_YESNO + MB_ICONQUESTION) == mrNo) 
			return;
		
		$findTags = ev_fmPHPEditor_btn_format::findTags($code);
		
		ev_fmPHPEditor_btn_format::deleteTags (&$code);
		ev_fmPHPEditor_btn_format::addTags (&$code);
		
		$formatedCode = trim (Formatter::format ($code));
        
        $x = c("fmPHPEditor->memo")->caretX;
        $y = c("fmPHPEditor->memo")->caretY;
        
        if(!$formatedCode && $code) 
        {
            return MessageBox(t("Failed to formatting. Check the code for syntax errors."), "", MB_OK + MB_ICONERROR);
        }
		
		if (!$findTags)
			ev_fmPHPEditor_btn_format::deleteTags (&$formatedCode);
		
        c("fmPHPEditor->memo")->text = $formatedCode;
    
        c("fmPHPEditor->memo")->caretX = $x;
        c("fmPHPEditor->memo")->caretY = $y;
    
        if($code != $formatedCode)
            c('fmPHPEditor->btn_cancel')->enabled = true;
    }
	

	// Возвращает TRUE, если PHP тэги найдены.
	public static function findTags ($code)
	{
		if (empty($code))
			return false;
		
		return (strpos(trim($code), '<?') === 0);
			
	}
	
	// Добавляет PHP тэги в код
	public static function addTags ($code, $allTags = true)
	{
		if (empty ($code))
			return;
		
		if (!self::findTags ($code))
			$code = ($allTags ? ('<?php' . "\n" . "\n" . $code . "\n" . "\n" . '?>') : ('<? ' . $code));
		
		return $code;
		
	}
	
	// Удаляет все PHP тэги из кода
	public static function deleteTags ($code)
	{
		if (empty($code))
			return;
		
		$code = trim($code);
		if (strpos($code, '<?php') === 0) {
			$code = substr($code, 5);
		
		} elseif (strpos($code, '<?') === 0) {
			$code = substr($code, 2);
		}
		
		if (strrpos($code, '?>') === (strlen($code) - 2)) {
			$code = substr($code, 0, -2);
		}
		
		// удаляем лишние пробелы и символы табуляции
		$code = trim($code);
		return $code;
	}
	
}