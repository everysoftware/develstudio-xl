<?php

/*
    XorCertificate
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

class XorCertificate
{
    public $storage;
    public $workTime;
    public $status;

    protected $key;

    public function __construct ($key = '~', $certificate = false)
    {
        $this->key = $key;

        if ($certificate)
            $this->status = self::openCertificate ($certificate);

        else $this->status = true;
    }

    public function saveCertificate ($file)
    {
        foreach ($this->storage as $id => $value)
            if ($value['type'] == 'protected')
                $protected[$id] = $value['value'];

            else $public[$id] = $value['value'];

        file_put_contents ($file, json_encode (array (
            'public'    => $public,
            'protected' => self::encode ($protected),

            'watermark' => self::encode (array (
                'key'            => sha1 ($this->key),
                'resources_hash' => sha1 (json_encode ($this->storage))
            )),

            'resources' => self::encode (array (
                'workTime' => $this->workTime
            ))
        )));
    }

    protected function openCertificate ($certificate)
    {
        if (is_file ($certificate))
            $certificate = file_get_contents ($certificate);

        $certificate = json_decode ($certificate, 1);

        if ($resources = self::decode ($certificate['resources']))
        {
            $this->workTime = $resources['workTime'];

            if ($this->workTime && time () >= $this->workTime)
                return false;

            if ($watermark = self::decode ($certificate['watermark']))
            {
                if (is_array ($certificate['public']))
                    foreach ($certificate['public'] as $id => $value)
                        $this->storage[$id] = array
                        (
                            'type'  => 'public',
                            'value' => $value
                        );

                if (is_array ($certificate['protected'] = self::decode ($certificate['protected'])))
                    foreach ($certificate['protected'] as $id => $value)
                        $this->storage[$id] = array
                        (
                            'type'  => 'protected',
                            'value' => $value
                        );

                if ($watermark['key'] == sha1 ($this->key) && $watermark['resources_hash'] == sha1 (json_encode ($this->storage)))
                    return true;

                else return false;
            }

            else return false;
        }

        else return false;
    }

    protected function xorEnc ($text)
    {
        $key = $this->key;

        while (strlen ($key) < strlen ($text))
            $key .= $key;

        return $text ^ $key;
    }

    protected function encode ($text)
    {
        return self::xorEnc (json_encode ($text));
    }

    protected function decode ($text)
    {
        return json_decode (self::xorEnc ($text), 1);
    }
}

?>
