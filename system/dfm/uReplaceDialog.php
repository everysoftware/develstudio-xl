<?php

class ev_fmReplaceDialog_replace {
	
	function onClick ($self) 
	{
		ev_fmReplaceDialog_replaceText::onKeyUp (0, 13);
	}
}

class ev_fmReplaceDialog_replaceAll {
	
	function onClick ($self) 
	{
		$findText = c('fmReplaceDialog->findText')->text;
		$text = c('fmPHPEditor.memo')->text;
		$replaceText = c('fmReplaceDialog->replaceText')->text;
		
		if (empty($findText) or empty($text))
		{
			MessageBox (t('Nothing found.'), '', MB_ICONERROR);
			return;
		}
		
		if (val('fmReplaceDialog->irreg')) 
		{
			err_no();
			$c = preg_match_all($findText, $text, &$a);
			
			if (!$c)
			{
				MessageBox (t('Nothing found.'), '', MB_ICONERROR);
				return;
			}
			
			$text = preg_replace($findText, $replaceText, $text);
			err_yes();
			
		} else {
			$c = val('fmReplaceDialog->reg') ? substr_count($text, $findText) : substr_count(strtolower($text), strtolower($findText));	
			$text = val('fmReplaceDialog->reg') ? str_replace ($findText, $replaceText, $text) // с учётом регистра
																	: str_ireplace ($findText, $replaceText, $text); // без учёта регистра
		}
		
		if (!$c) // === 0 || Error
		{			
			MessageBox (t('Nothing found.'), '', MB_ICONERROR);
			return;
		}

		c('fmPHPEditor.memo')->text = $text;								
		MessageBox (t("Replacement is over. Replaced %s matches.", $c), '', MB_ICONINFORMATION);
	}
}

class ev_fmReplaceDialog_reg {
	
	function onClick ($self) 
	{
		
		unset($GLOBALS['__find']);
        unset($GLOBALS['__findIndex']);
		
	}
	
}

class ev_fmReplaceDialog_irreg {
	
	function onClick ($self) 
	{
		$self = _c($self);
		
		unset($GLOBALS['__find']);
        unset($GLOBALS['__findIndex']);
		
		c('fmReplaceDialog->reg')->enabled = !$self->checked;
		// c('fmReplaceDialog->cycle')->enabled = !$self->checked;
		
		c('fmReplaceDialog->label1')->caption = $self->checked ? t('Pattern:') : t('Find:');
		
	}
	
}

class ev_fmReplaceDialog_replaceText {
	
	function onKeyUp ($self, $key) 
	{
		
		if ($key == VK_RETURN || $key == 114)
		{
			if (!c('fmPHPEditor.memo')->selText) {
				unset($GLOBALS['__find']);
				unset($GLOBALS['__findIndex']);
				
				return ev_fmReplaceDialog_findText::onKeyUp(0, 13);
			}

			// все гениальное - просто :))
			c('fmPHPEditor.memo')->selText = c('fmReplaceDialog->replaceText')->text;
		}
		
	}
	
}

class ev_fmReplaceDialog_findText 
{
	
	static function onKeyDown ($self, $key) 
	{
        if ($key == VK_RETURN || $key == 114)
		{
            if (!c('fmReplaceDialog->findText')->text) 
				return;
            
            if (!isset($GLOBALS['__findIndex']))
                $GLOBALS['__findIndex'] = 0;
            
            
            c('fmPHPEditor->memo')->selStart = 0;
            c('fmPHPEditor->memo')->selEnd   = 0;

            $item = myEvents::findTextItem($GLOBALS['__findIndex']);

			list($start, $length) = $item;

            if (!isset($item))
			{
				$GLOBALS['__findIndex'] = 0;

                if (sizeof($GLOBALS['__find']) == 0)
				{
                    MessageBox (t('Nothing found.'), '', MB_ICONERROR);
					
					return;
                } elseif (!c('fmReplaceDialog->cycle')->checked) // зацикливание поиска
				{
                    MessageBox (t("Search is over. Found %s matches.", sizeof($GLOBALS['__find'])), '', MB_ICONINFORMATION);
					return;
				}
				
				unset($GLOBALS['__find']);
				$start = myEvents::findTextItem($GLOBALS['__findIndex']); // фикс с обнулением.
            }
            
            ++$GLOBALS['__findIndex'];
            
            c('fmPHPEditor->memo')->selStart = $start;
            c('fmPHPEditor->memo')->selEnd   = $start + $length + 1;
            // c('fmPHPEditor->memo')->setFocus();
            
        } 
		else {

            $GLOBALS['__findIndex'] = 0;
            myEvents::findText();
        }
		
	}
	
}

class ev_fmReplaceDialog_next {
	
	static function onClick ($self) {
		ev_fmReplaceDialog_findText::onKeyDown (0, 13);
	}
}

?>