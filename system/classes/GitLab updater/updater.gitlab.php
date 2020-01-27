<?php

/*
    GLUpdater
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

    -----------------------

    Для работы необходимы:
	- updater/7z.exe
	- updater/curl.exe

	И все необходимые для них компоненты
*/

class GLUpdater
{
	public $url; // Ссылка на API нужного репозитория

	/*
		string @author     - Автор репозитория
		string @repository - Название репозитория

		Генерация ссылки на API репозитория
	*/

	public function __construct ($author, $repository)
	{
		$this->url = 'https://gitlab.com/api/v4/projects/'. urlencode ("$author/$repository") .'/repository/';
	}

	/*
		[mixed (string) @sinceDate = false] - Дата и время в формате GitLab-репозиториев, после которых нужно вывести обновления

		Возвращает информацию о последней версии проекта, если таковая имеется

		(bool) false - Обновлений нет
		(int) -1     - Ошибка получения списка коммитов
	*/

	public function checkForUpdatesByDate ($sinceDate = false)
	{
		$commits = self::getCommitsHistory ($sinceDate);

		if ($commits)
			return sizeof ($commits) > 0 ? $commits[0] : false;

		else return -1;
	}

	/*
		[mixed (string) @currentVersion = false] - Текущая версия проекта (в т.ч. "v1.0", "1.0" и т.п.)

		Возвращает информацию о последней версии проекта, если таковая имеется

		(bool) false - Обновлений нет
		(int) -1     - Ошибка получения списка коммитов
	*/

	public function checkForUpdatesByVersion ($currentVersion = false)
	{
		$commits = self::getCommitsHistory ();

		if ($commits)
		{
			if ($commits[0]['title'] > $currentVersion)
				return $commits[0];

			else return false;
		}

		else return -1;
	}

	/*
		Скачивает репозиторий GitLab в папку updater/downloads. При использовании метода старые файлы удаляются

		Возвращает путь до папки updater/downloads
	*/

	public function download ()
	{
		$downloadsDir = dirname (param_str (0)) .'/updater/downloads/';
		$tempName     = rand (1, 99999999) .'.tar.gz';

		rmdir ($downloadsDir);
		mkdir ($downloadsDir);

		shell_exec ('cd "'. dirname (param_str (0)) .'/updater/" && curl.exe -G "'. $this->url .'archive" --output "downloads/'. $tempName .'" && 7z.exe e "downloads/'. $tempName .'" -odownloads && 7z.exe x "downloads/'. substr ($tempName, 0, -3) .'" -odownloads');

		unlink ($downloadsDir .$tempName);
		unlink ($downloadsDir .substr ($tempName, 0, -3));
		unlink ($downloadsDir .'pax_global_header');

		$dir = end (scandir ($downloadsDir));

		shell_exec ('xcopy "'. $downloadsDir . $dir .'" "'. dirname (param_str (0)) .'/updater/downloads' .'" /E /C /Q /Y && rmdir "'. $downloadsDir . $dir .'" /S /Q');

		return $downloadsDir;
	}

	/*
		[mixed (string) @sinceDate = false] - Дата и время в формате GitLab-репозиториев, после которых нужно вывести обновления

		Возвращает историю коммитов за определённый период времени (false - за всё время), или (bool) false в случае ошибки
	*/

	public function getCommitsHistory ($sinceDate = false)
	{
		$commits = shell_exec ('"'. dirname (param_str (0)) .'/updater/curl.exe" -G "'. $this->url .'commits'. ($sinceDate ? ('?since='. $sinceDate) : '').'"');

		if (is_array ($commits = json_decode ($commits, true)))
			return $commits;

		else return false;
	}
}


?>
