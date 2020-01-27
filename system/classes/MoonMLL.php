<?php

/*
    MoonMLL | Moon Machine Learning Library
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

class MoonML
{
    protected $network; // Сеть

    /*
       array @preset - пресет (шаблон) сети

       [bool @isNetwork = false] - использовать ли @preset как готовую сеть, или нет
    */

    public function __construct ($preset, $isNetwork = false) // Создание сети
    {
        if (!$isNetwork)
        {
            $this->network = array ();

            self::createNetworkByPreset ($preset); // Создаём сеть по шаблону
        }

        else $this->network = $preset;
    }

    /*
        array @inputs - массив входов

        [bool @full = true] - вернуть ли полный ответ для каждого слоя сети
    */

    public function getResult ($inputs, $full = true) // Получить ответ от сети
    {
        foreach ($this->network as $layer => $neurons) // Проходим по каждому слою
        {
            $pAnswers   = array ();
            $layerGroup = current (explode ('.', $layer)); // Получаем группу слоёв

            if ($layerGroup == 1)
                $answers[$layer] = self::countLayer ($layer, $inputs); // Подсчёт входа

            else
            {
                foreach ($answers as $layer2 => $answer)
                    if (current (explode ('.', $layer2)) == $layerGroup-1)
                        $pAnswers[] = $answer;

                $answers[$layer] = self::countLayer ($layer, $pAnswers); // Остальной подсчёт
            }
        }

        if ($full == true)
            return $answers;

        else
        {
            $endLayerGroup = current (explode ('.', end (array_keys ($answers)))); // Последняя группа слоёв

            foreach ($answers as $layer => $answer) // Проходим по ответам
                if (current (explode ('.', $layer)) == $endLayerGroup)
                    $return[$layer] = $answer; // Записываем ответы

            return $return;
        }
    }

    /*
        array @inputs - расширенный набор входов
    */

    public function massCheck ($inputs) // Проверка сети
    {
        $goods = 0; // Верных
        $alls  = 0; // Всего
        $mses  = 0; // Общий MSE
        
        foreach ($inputs as $id => $input) // Проходим по входу
        {
            $answers = self::getResult ($input['input'], false); // Получаем ответ по тесту

            if (self::multiCompare ($answers, $input['output'])) // Сравниваем ответы
                $goods++;

            $alls++;

            $mse = self::getMSE ($answer, $input['output']); // Получаем MSE

            # Записываем лог
            $log[] = array
            (
                'actual'   => $answers,
                'expected' => $input['output'],
                'MSE'      => $mse
            );
        
            $mses += $mse;
        }

        $log = print_r ($log, 1);
        $log = "Total goods: $goods / $alls\nMiddle Square Error: ". $mses / $alls ."\n\n$log";
        
        return $log;        
    }

    /*
        array  @trainList - список для тренировки

        [int @ages = 1000]          - кол-во эпох обучения (прогонов тестов по сети)
        [double @learnRate = 0.7]   - коэффициент обучения
        [bool @deepLearning = true] - использовать ли глубокое, более длительное и узконаправленной обучение (лучше ненадо...)
    */

    public function trainNetwork ($trainList, $ages = 1000, $learnRate = 0.7, $deepLearning = true) // Тренировка сети
    {
        for ($i = 0; $i < $ages; $i++) // Проходим по эрам
            foreach ($trainList as $id => $input) // Проходим по тестам
            {
                $answers = self::getResult ($input['input']); // Получаем полный ответ на тест

                foreach (array_reverse ($this->network) as $layer => $neurons) // Проходим по перевёрнутой сети (с конца к началу)
                    foreach ($neurons['weights'] as $neuron => $weight) // Проходим по весам нейронов
                    {
                        if ($deepLearning) // Если установлено глубокое обучение
                        {
                            $layerGroup = current (explode ('.', $layer)); // Текущая группа слоёв

                            if ($layerGroup == 1)
                                $output = $input['input'][$neuron % sizeof ($input['input'])]; // Обучение по входу

                            else
                            {
                                foreach ($answers as $lr => $answer) // Проходим по массиву ответов
                                    if (current (explode ('.', $lr)) == $layerGroup-1)
                                        $output[$lr] = $answer; // Записываем ответы в массив
                            }
                        }

                        else $output = $input['input'][$neuron % sizeof ($input['input'])]; // Иначе обучение по входу

                        $this->network[$layer]['weights'][$neuron] = self::getRetrainedWeight ($answers[$layer], $input['output'], $weight, $output, $learnRate); // Обученеи сети

                        unset ($output);
                    }
            }
    }

    public function getNetwork () // Получение сети
    {
        return $this->network;
    }

    /*
        array @preset - пресет (шаблон) сети
    */

    protected function createNetworkByPreset ($preset) // Создание сети по шаблону
    {
        foreach ($preset as $pid => $lids) // Проходим по группам слоёв
            foreach ($lids['weights'] as $lid => $weights) // Проходим по весам слоёв
                self::createLayer ("$pid.$lid", $weights, $lids['function']); // Создаём слои
    }

    /*
        string @layerID - ID слоя
        array  @weights - начальные веса

        [function @func = null] - функция слоя
        (
            Замечу, что в библиотеке предусмотрены 3 стандартных функции:
            - Сигмоида
            - Гиперболический тангенс
            - Двоичная пороговая
        )
    */

    protected function createLayer ($layerID, $weights, $func = null) // Создать слой
    {
        $this->network[$layerID]['weights']  = $weights; // Записываем вес
        $this->network[$layerID]['function'] = $func;    // Записываем активационную функцию
    }

    /*
        string @layerID - ID слоя
        array  @inputs  - массив входа
    */

    protected function countLayer ($layerID, $inputs) // Посчитать ответ на слое
    {
        $sum = 0;
		
		foreach ($this->network[$layerID]['weights'] as $id => $weight) // Проходим по весам слоя
			$sum += $weight * $inputs[$id]; // Суммируем произведение веса и входа

		if ($this->network[$layerID]['function'] == null) // Если не указана активационная функция
			return self::sigmoid ($sum); // Сигмоидальная

		else
			return $this->network[$layerID]['function'] ($sum); // Иначе указанная
    }

    /*
        double @actual    - текущий ответ нейрона
        double @expected  - ожидаемый ответ нейрона
        double @weight    - текущий вес нейрона
        double @output    - поданное число на вход нейрона
        double @learnRate - коэффициент обучения

        Замечу, что если при обучении сети не указать параметр "глубокое обучение", то сеть будет обучаться несовсем корректно,
        т.к. в параметр @output будут передаваться неверные значения
    */
    
    protected function getRetrainedWeight ($actual, $expected, $weight, $output, $learnRate) // Получение перетренерованного веса нейрона
	{
        if (is_array ($expected)) // Если передан массив ожидаемых ответов
        {
            foreach ($expected as $id1 => $exp) // Проходим по ожидаемым ответам
                if (is_array ($output)) // Если передан массив предыдущих входов (глубокое обучение)
                    foreach ($output as $id2 => $opt) // Проходим по предыдущим входам
                        $weight = self::getRetrainedWeight ($actual, $exp, $weight, $opt, $learnRate); // Обновляем вес нейрона (1)

                else $weight = self::getRetrainedWeight ($actual, $exp, $weight, $output, $learnRate); // Иначе обновляем вес нейрона (2)

            return $weight;
        }

        elseif (is_array ($output)) // Если передан массив предыдущих входов
        {
            foreach ($output as $id => $opt) // Проходим по предыдущим входам
                $weight = self::getRetrainedWeight ($actual, $expected, $weight, $opt, $learnRate); // Обновляем вес нейрона

            return $weight;
        }

        else // Иначе просто считаем
        {
            $error       = $actual - $expected;
            $weightDelta = $learnRate * $error * $output * abs ($weight);
            $newWeight   = $weight - $weightDelta;

            return $newWeight;
        }
    }
    
    /*
        double @actual   - текущий ответ сети
        double @expected - ожидаемый ответ сети
    */

    protected function getMSE ($actual, $expected) // Получение квадрата ошибки сети
	{
        if (is_array ($actual) || is_array ($expected)) // Если переданы массивы
		{
            $mses = 0; // Общий MSE
            $alls = 0; // Всего

            # В общем тут умная рекурсионная математика
            if (is_array ($actual) && !is_array ($expected))
                foreach ($actual as $id => $value)
                {
                    $mses += self::getMSE ($value, $expected);
                    
                    $alls++;
                }

            else foreach ($expected as $id => $value)
            {
                $mses += self::getMSE ($actual, $value);
                
                $alls++;
            }

            return $mses / $alls;
        }

        else return ($actual - $expected) * ($actual - $expected); // Иначе просто считаем
    }
    
    /*
        double @n - входной параметр
    */

	public function sigmoid ($n) // Сигмоида
	{
		return 1 / (1 + exp ($n * -1));
    }

    /*
        double @n - входной параметр
        
        [double @e = 1] - свободная экспонента
    */

    public function hyperbolic_tan ($n, $e = 1) // Гиперболический тангенс
    {
        return tanh ($n / $e);
    }

    /*
        double @n - входной параметр
        
        [double @limit = 0.5] - лимит для перевода
    */

    public function bin_limit ($n, $limit = 0.5) // Жёсткая пороговая функция
    {
        return ($n > $limit) ? 1 : 0;
    }

    /*
        array @array1 - массив №1
        array @array2 - массив №2

        Если вы считаете что это какой-то велосипед и вообще лишнее, то вы ошибаетесь...
    */

    protected function multiCompare ($array1, $array2) // Сопоставление двух массивов
    {
        # Получаем только значения т.к. индексы нам не интересны

        if (!is_array ($array1))
            $array1 = array ($array1);

        else $array1 = array_values ($array1);

        if (!is_array ($array2))
            $array2 = array ($array2);

        else $array2 = array_values ($array2);

        # Проверяем на соответствие

        if (sizeof ($array1) != sizeof ($array2)) // Выходим если разные размеры
            return false;

        foreach ($array1 as $id => $value) // Проходим по первому массиву
            if ($array2[$id] != $value) // Выходим, если элементы не равны
                return false;

        return true;
    }
}

?>
