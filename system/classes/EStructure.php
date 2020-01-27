<?php

/*
    Extensive Structure
    Copyright © 2018  Podvirnyy Nikita (KRypt0n_)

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

class Database
{
    protected $dir; // Директория размещения базы
    protected $len; // Длина разбиения префикса индекса
    protected $key; // Ключ шифрования

    public function __construct ($dir, $explodeLength = 5, $encryptionKey = null) // Создания объекта базы данной
    {
        if ($explodeLength < 0)
            $explodeLength = 0;

        $this->dir = $dir;
        $this->len = $explodeLength;
        $this->key = $encryptionKey;
    }

    /*
        @id    - Индекс
        @value - Значение

        @asIs [bool false] - Использовать индекс без хеширования
    */

    public function set ($id, $value, $asIs = false) // Добавление элемента в базу данных
    {
        $id = self::clear ($id);

        $path = $this->dir;
        $len  = min (strlen ($id)-1, $this->len);

        for ($i = 0; $i < $len; $i++)
        {
            $path .= '/'. $id[$i];
            
            if (!is_dir ($path))
                mkdir ($path);
        }

        if (!$asIs)
            $id = sha1 ($id);

        file_put_contents ($path .'/'. $id, self::encode ($value));
    }

    /*
        @id - Индекс

        @asIs [bool false] - Использовать индекс без хеширования
    */

    public function get ($id, $asIs = false) // Получение элемента из базы данных
    {
        $id = self::clear ($id);

        $path = $this->dir;
        $len  = min (strlen ($id)-1, $this->len);

        for ($i = 0; $i < $len; $i++)
        {
            $path .= '/'. $id[$i];
            
            if (!is_dir ($path))
                return false;
        }

        if (!$asIs)
            $id = sha1 ($id);

        if (file_exists ($path .'/'. $id))
            return self::decode (file_get_contents ($path .'/'. $id));

        else return false;
    }

    /*
        @id - Индекс

        @asIs [bool false] - Использовать индекс без хеширования
    */

    public function isId ($id, $asIs = false) // Проверка существования элемента в базе данных
    {
        $id = self::clear ($id);

        $path = $this->dir;
        $len  = min (strlen ($id)-1, $this->len);

        for ($i = 0; $i < $len; $i++)
        {
            $path .= '/'. $id[$i];
            
            if (!is_dir ($path))
                return false;
        }

        if (!$asIs)
            $id = sha1 ($id);

        return file_exists ($path .'/'. $id);
    }

    /*
        @id - Индекс

        @asIs [bool false] - Использовать индекс без хеширования
    */

    public function erase ($id, $asIs = false) // Удаление элемента из базы данных
    {
        $id = self::clear ($id);

        $path = $this->dir;
        $len  = min (strlen ($id)-1, $this->len);

        for ($i = 0; $i < $len; $i++)
        {
            $path .= '/'. $id[$i];
            
            if (!is_dir ($path))
                mkdir ($path);
        }

        if (!$asIs)
            $id = sha1 ($id);

        unlink ($path .'/'. $id);
    }

    /*
        @prefix - Префикс индексов для поиска

        @all [bool true] - Поиск индексов, в которых префикс может совпадать не полностью с заданным. К примеру:

        Индексы:

        test1
        test2
        tendro

        Заданный префикс: test

        Если all = true, тогда функция выведет:

        test1
        test2
        tendro

        т.к. у них есть начало на букву t

        Если all = false, тогда функция выведет:

        test1
        test2

        т.к. у них полный заданный префикс test, а у tendro - tend
    */

    public function prefixSearch ($prefix, $all = true) // Поиск элементов в базе данных по префиксу
    {
        $prefix = self::clear ($prefix);

        $path = $this->dir;
        $len  = min (strlen ($prefix), $this->len);

        for ($i = 0; $i < $len; $i++)
        {
            $path .= '/'. $prefix[$i];
            
            if (!is_dir ($path))
                break;

            elseif ($all)
            {
                $files = array_slice (scandir ($path), 2);

                foreach ($files as $id => $file)
                    if (!is_dir ($file = $path .'/'. $file))
                        $list .= $file ."\n";
            }
        }

        $files = explode ("\n", self::getFilesList ($path));

        foreach ($files as $id => $file)
            $list .= $file ."\n";

        return explode ("\n", trim ($list));
    }

    /*
        @root - Корень индексов (их префикс)

        @minRootLen [int 1] - Минимальная длина префикса индекса, который совпадает с заданным корнем (1 - когда совпадает хотя-бы первый символ корня и префикса индекса)
    */

    public function rootErase ($root, $minRootLen = 1) // Удаление элементов в базе данных по корню
    {
        $root = self::clear ($root);
        
        $path = $this->dir;
        $len  = min (strlen ($root), $this->len);

        for ($i = 0; $i < $len; $i++)
        {
            $path .= '/'. $root[$i];
            
            if (!is_dir ($path))
                break;

            elseif ($i >= $minRootLen-1)
            {
                $files = array_slice (scandir ($path), 2);

                foreach ($files as $id => $file)
                    if (!is_dir ($file = $path .'/'. $file))
                        unlink ($file);
            }
        }

        $files = explode ("\n", self::getFilesList ($path));

        foreach ($files as $id => $file)
            unlink ($file);

        rmdir ($this->dir .'/'. $root[0]);
    }

    /*
        @dir - Директория для рекурсивного поиска
    */

    public function getFilesList ($dir) // Рекурсивный поиск файлов в директории
    {
        $files = array_slice (scandir ($dir), 2);
        
		foreach ($files as $id => $file) 
            if (!is_dir ($dir .'/'. $file))
                $returnFiles .= $dir .'/'. $file ."\n";

            else $returnFiles .= self::getFilesList ($dir .'/'. $file);

		return trim ($returnFiles);
	}

    /*
        @text - Текст для шифрования
    */

    protected function encode ($text) // Шифрование текста
    {
        if ($this->key != null)
            return base64_encode (self::xorEnc (serialize ($text), $this->key));

        else return base64_encode (serialize ($text));
    }

    /*
        @text - Текст для дешифрования
    */

    protected function decode ($text) // Дешифрование текста
    {
        if ($this->key != null)
            return unserialize (self::xorEnc (base64_decode ($text), $this->key));

        else return unserialize (base64_decode ($text));
    }

    /*
        @line - Строка для очистки
    */

    protected function clear ($line) // Очистка строки от пробелов
    {
        return str_replace (' ', '', $line);
    }

    /*
        @text - Текст для обработки
        @key  - Ключ для обработки
    */

    protected function xorEnc ($text, $key) // Обработка текста XOR методом
    {
        $tl = strlen ($text);

        while (strlen ($key) < $tl)
            $key .= $key . sha1 ($key);

        for ($i = 0; $i < $tl; $i++)
            $str .= $text[$i] ^ $key[$i];

        return $str;
    }
}

?>
