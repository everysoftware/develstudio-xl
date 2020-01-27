<?php

// Author: KRypt0n_ (vk.com/technomindlp || vk.com/hphp_convertation)

class socket
{
    protected $socket;
    protected $ip;
    protected $port;

    public function __construct ($ip = '127.0.0.1', $port = '8080')
    {
        $remote_ip = file_get_contents ('http://duckduckgo.com/?q=ip&ia=answer');
        $remote_ip = substr ($remote_ip, strpos ($remote_ip, 'Your IP address is '));
        $remote_ip = substr ($remote_ip, 0, strpos ($remote_ip, 'in'));
        $remote_ip = trim (substr ($remote_ip, 19));

        $this->ip   = $remote_ip;
        $this->port = $port;

        $this->socket = stream_socket_server ("tcp://$ip:$port");
    }

    public function read ()
    {
        while ($connection = stream_socket_accept ($this->socket, -1))
            return json_decode (fread ($connection, 8192), true);
    }

    public function write ($ip, $port, $text)
    {
        $socket = stream_socket_client ("tcp://$ip:$port");

        fwrite ($socket, json_encode (array (
            'sender_address' => $this->ip .':'. $this->port,
            'data' => $text
        )));

        fclose ($socket);
    }
}

?>
