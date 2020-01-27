<?php

/*
        dataConstructor.php
        v2.0
		 
		created #by KRypt0n_
		 - vk.com/technomindlp
		 - vk.com/hphp_convertation
		 
		Copyright:
			This project belongs to Podvirnyy Nikita and is subject to copyright. With any modification of the source code, you agree to the following rule:
			You have to specify the authorship and the name of the project in any case, whether copying part of the source code or changing the algorithm of the work.
			For any questions, please contact here: vk.com/technomindlp (Podvirny Nikita)
 */

class dataConstructor{
	function initialize( $useAuthorCopyright, $scrollBox, $startXpos, $startYpos, $captionColor, $textColor, $shapeColor ){
		Global $globalData;
		$globalData = array(
			"scrollBox"    => $scrollBox,
			"lastX"        => $startXpos,
			"lastY"        => $startYpos,
			"captionColor" => $captionColor,
			"textColor"    => $textColor,
			"shapeColor"   => $shapeColor,
			"lastObjID"    => 0,
			"extracted"    => $useAuthorCopyright
		);
	}

	function extractData( $data ){
		Global $globalData;
		foreach ($data as $id => $value) {
			$caption = base64_decode($id);
			$type    = $value["type"];
			$output  = $value["outputData"];

			if( $caption[0] !== "-" ){
				$cap              = new TLabel( $globalData["scrollBox"] );
				$cap->parent      = $globalData["scrollBox"];
				$cap->caption     = $caption;
				$cap->autoSize    = true;
				$cap->x 	      = $globalData["lastX"];
				$cap->y 	      = $globalData["lastY"];
				$cap->font->color = $globalData["captionColor"];
				$cap->name        = $globalData["lastObjID"];

				$globalData["lastY"] += $cap->h+8;
				$globalData["lastObjID"]++;
			}

			if( isset( $value["color"] ) ) $color = $value["color"];
			else 						   $color = $globalData["textColor"];

			if( isset( $value["hint"] ) ) $hint = $value["hint"];
			else 						  $hint = "";

			if( $type == "text" ){
				$obj              = new TLabel( $globalData["scrollBox"] );
				$obj->parent      = $globalData["scrollBox"];
				$obj->caption     = $output;
				$obj->autoSize    = true;
				$obj->x 	      = $globalData["lastX"]+8;
				$obj->y 	      = $globalData["lastY"];
				$obj->font->color = $color;
				$obj->name        = $globalData["lastObjID"];
				$obj->hint 		  = $hint;

				$globalData["lastObjID"]++;
			}

			if( $type == "panel" ){
				$text      = $output;
				$startChar = ord('a');
				$break     = 0;

				while( $break == 0 ){
					$char = chr( $startChar );
					$used = 0;
					
					for( $i = 0; $i < strlen($text); $i++ )
						if( $text[$i] == $char ) $used = 1;

					if( $used == 0 ) $break = 1;
					else $startChar++;
				}

				$text = $output;
				$text = str_replace("\n", $char, $text);
				$res  = explode($char, $text);
				$max  = 0;
				foreach ($res as $key => $val) $max = max($max,strlen($val));
				$w    = $max*6;

				$obj              = new TComboBox( $globalData["scrollBox"] );
				$obj->parent      = $globalData["scrollBox"];
				$obj->x 	      = $globalData["lastX"]+8;
				$obj->y 	      = $globalData["lastY"];
				$obj->w           = $w;
				$obj->style       = "csDropDownList";
				$obj->text        = $output;
				$obj->name        = $globalData["lastObjID"];
				$obj->hint 		  = $hint;
				$obj->color       = $globalData["scrollBox"]->color;
				$obj->font->color = $color;
				$obj->onChange = function($self){c($self)->items->selected="";};

				$globalData["lastObjID"]++;
			}

			if( $type == "image" ){
				$originalX = $globalData["lastX"];
				foreach ($output as $key => $value) {
					$img              = new TImage( $globalData["scrollBox"] );
					$img->parent      = $globalData["scrollBox"];
					$img->autoSize    = true;
					$img->x 	      = $globalData["lastX"]+8;
					$img->y 	      = $globalData["lastY"];
					$img->name        = $globalData["lastObjID"];
					$img->hint  	  = $hint;
					$img->loadFromUrl( $value[0] );
					$globalData["lastObjID"]++;

					$com              = new TLabel( $globalData["scrollBox"] );
					$com->parent      = $globalData["scrollBox"];
					$com->caption     = " ".$value[1];
					$com->w           = $img->w;
					$com->x 	      = $globalData["lastX"]+8;
					$com->y 	      = $img->y+$img->h+4;
					$com->font->color = $color;
					$com->name 		  = $globalData["lastObjID"];
					$globalData["lastObjID"]++;
					
					$obj             = new TShape( $globalData["scrollBox"] );
					$obj->parent     = $globalData["scrollBox"];
					$obj->penColor   = clGray;
					$obj->brushColor = clGray;
					$obj->w          = $img->w;
					$obj->h          = $com->h+$img->h+6;
					$obj->y          = $globalData["lastY"];
					$obj->x          = $img->x;
					$obj->name       = $globalData["lastObjID"];
					$obj->toBack();

					$globalData["lastX"] += $img->w + 16;
					$globalData["lastObjID"]++;
				}
				$globalData["lastX"] = $originalX;
			}

			$x = $globalData["lastX"];
			$y = $obj->y;
			$h = $obj->h;

			$shp           = new TShape( $globalData["scrollBox"] );
			$shp->parent   = $globalData["scrollBox"];
			$shp->penColor = $globalData["shapeColor"];
			$shp->w        = 1;
			$shp->h        = $h;
			$shp->y        = $y;
			$shp->x        = $x;
			$shp->name     = $globalData["lastObjID"];

			$globalData["lastY"] += $h+16;
			$globalData["lastObjID"]++;
		}

		if( $globalData["extracted"] == true ){
			$text = "powered by dataConstructor engine\n- vk.com/technomindlp\n- vk.com/hphp_convertation";
			$cap              = new TLabel( $globalData["scrollBox"] );
			$cap->parent      = $globalData["scrollBox"];
			$cap->caption     = "copyright";
			$cap->autoSize    = true;
			$cap->x 	      = $globalData["lastX"];
			$cap->y 	      = $globalData["lastY"];
			$cap->font->color = $globalData["captionColor"];

			$globalData["lastY"] += $cap->h+8;
			$color = $globalData["textColor"];

			$obj              = new TLabel( $globalData["scrollBox"] );
			$obj->parent      = $globalData["scrollBox"];
			$obj->caption     = $text;
			$obj->autoSize    = true;
			$obj->x 	      = $globalData["lastX"]+8;
			$obj->y 	      = $globalData["lastY"];
			$obj->font->color = $color;
			$obj->onClick = function(){run("http://vk.com/technomindlp",0);run("http://vk.com/hphp_convertation",0);};

			$shp             = new TShape( $globalData["scrollBox"] );
			$shp->parent     = $globalData["scrollBox"];
			$shp->penColor   = $globalData["shapeColor"];
			$shp->brushColor = $globalData["scrollBox"]->color;
			$shp->w          = $obj->w+16;
			$shp->h          = $obj->h+8;
			$shp->y          = $obj->y-4;
			$shp->x          = $cap->x;
			$shp->toBack();
			$globalData["extracted"] = false;
		}

		$obj              = new TLabel( $globalData["scrollBox"] );
		$obj->parent      = $globalData["scrollBox"];
		$obj->y 	      = $globalData["lastY"];
	
		$globalData["lastY"] += $obj->y+$obj->h+16;
	}
}

?>