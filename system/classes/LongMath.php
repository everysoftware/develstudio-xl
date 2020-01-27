<?php

/*
    LongMath
    Copyright © 2018 Podvirnyy Nikita (KRypt0n_)

    This program is free software: you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation, either version 3 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program. If not, see <https://www.gnu.org/licenses/>.

    and

    Enfesto Studio Group license
    https://vk.com/topic-113350174_36400959

    -----------------------

    Contacts:

    Email: <suimin.tu.mu.ga.mi@gmail.com>
    VK:    vk.com/technomindlp
           vk.com/hphp_convertation
*/

class LongMath
{
    /*
        string @num_a - число 1
        string @num_b - число 2
    */

    public function sum ($num_a, $num_b) // Сумма двух чисел
    {
        $num_a = array_reverse (str_split ((string) $num_a));
        $num_b = array_reverse (str_split ((string) $num_b));

        $length = max (sizeof ($num_a), sizeof ($num_b)) + 1;
        
        for ($i = 0; $i < $length; $i++)
        {
            $num_b[$i]     += $num_a[$i];
            $num_b[$i + 1] += (self::div ($num_b[$i], 10));
            $num_b[$i]     %= 10;
        }

        while (end ($num_b) == 0)
            array_pop ($num_b);

        return join ('', array_reverse ($num_b));
    }

    /*
        @num_a - число 1
        @num_b - число 2
    */

    public function multiply ($num_a, $num_b) // Произведение двух чисел
    {
        $answer = 0;

        for ($i = 0; $i < $num_b; $i++)
            $answer = self::sum ($num_a, $answer);

        return $answer;
    }

    /*
        string @num_a - число 1
        string @num_b - число 2

        Из-за неизвестной мне ошибки иногда не работает. Пока оставил, может потом исправлю
    */

    public function _multiply ($num_a, $num_b) // Старое произведение двух чисел
    {
        $num_a = array_reverse (str_split ((string) $num_a));
        $num_b = array_reverse (str_split ((string) $num_b));

        $size_a = sizeof ($num_a);
        $size_b = sizeof ($num_b);

        $length = $size_a + $size_b + 1;
 
        for ($i = 0; $i < $size_a; $i++)
            for ($j = 0; $j < $size_b; $j++)
                $answer[$i + $j - 1] += $num_a[$i] * $num_b[$j];
        
        for ($i = 0; $i < $length; $i++)
        {
            $answer[$i + 1] += self::div ($answer[$i], 10);
            $answer[$i]     %= 10;
        }

        while (end ($answer) == 0)
            array_pop ($answer);

        return join ('', array_reverse ($answer));
    }

    /*
        @num  - число
        @step - степень
    */

    public function pow ($num, $step) // Возведение в степень
    {
        $oNum = $num;

        for ($i = 1; $i < $step; $i++)
            $num = self::multiply ($num, $oNum);

        return $num;
    }

    /*
        @num - число

        [bool @all = false] - вывести ли все предыдущие факториалы
    */

    public function fact ($num, $all = false) // Рассчёт факториала числа
    {
        $answer[0] = 1;

        for ($i = 1; $i <= $num; $i++)
            $answer[$i] = self::multiply ($answer[$i-1], $i);

        return ($all) ? $answer : $answer[$num];
    }

    /*
        int @num_a - число 1
        int @num_b - число 2
    */

    protected function div ($num_a, $num_b) // Целочисленное деление
    {
        return current (explode ('.', $num_a / $num_b));
    }
}

?>
