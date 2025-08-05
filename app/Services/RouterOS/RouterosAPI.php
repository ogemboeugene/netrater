<?php

namespace App\Services\RouterOS;

/**
 * RouterOS API PHP Class
 * 
 * This is a simplified version of the MikroTik RouterOS API class
 * for NetRator WiFi Billing System integration.
 */
class RouterosAPI
{
    public $timeout = 30;
    private $socket;
    private $connected = false;

    /**
     * Connect to RouterOS
     */
    public function connect(string $ip, string $username, string $password, int $port = 8728): bool
    {
        try {
            $this->socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
            socket_set_option($this->socket, SOL_SOCKET, SO_RCVTIMEO, ['sec' => $this->timeout, 'usec' => 0]);
            
            if (!socket_connect($this->socket, $ip, $port)) {
                return false;
            }

            // Login sequence
            $this->write('/login');
            $response = $this->read();
            
            if (!isset($response[0]['=ret'])) {
                return false;
            }

            $hash = $response[0]['=ret'];
            $md5 = md5(chr(0) . $password . pack('H*', $hash));
            
            $this->write('/login', [
                '=name=' . $username,
                '=response=00' . $md5
            ]);
            
            $response = $this->read();
            
            if (isset($response[0]['!done'])) {
                $this->connected = true;
                return true;
            }
            
            return false;
            
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Execute command
     */
    public function comm(string $command, array $arguments = []): array
    {
        if (!$this->connected) {
            return [];
        }

        $this->write($command, $arguments);
        return $this->read();
    }

    /**
     * Disconnect from RouterOS
     */
    public function disconnect(): void
    {
        if ($this->socket && $this->connected) {
            socket_close($this->socket);
            $this->connected = false;
        }
    }

    /**
     * Write command to socket
     */
    private function write(string $command, array $arguments = []): void
    {
        $data = $this->encodeLength(strlen($command)) . $command;
        
        foreach ($arguments as $arg) {
            $data .= $this->encodeLength(strlen($arg)) . $arg;
        }
        
        $data .= chr(0); // End of command
        
        socket_write($this->socket, $data, strlen($data));
    }

    /**
     * Read response from socket
     */
    private function read(): array
    {
        $response = [];
        
        while (true) {
            $length = $this->readLength();
            
            if ($length === 0) {
                break;
            }
            
            $data = '';
            while (strlen($data) < $length) {
                $chunk = socket_read($this->socket, $length - strlen($data));
                if ($chunk === false) {
                    break 2;
                }
                $data .= $chunk;
            }
            
            if (substr($data, 0, 1) === '!') {
                $response[] = ['!' . substr($data, 1) => true];
                if (substr($data, 1, 4) === 'done') {
                    break;
                }
            } else {
                $response[] = $this->parseAttributes($data);
            }
        }
        
        return $response;
    }

    /**
     * Read length from socket
     */
    private function readLength(): int
    {
        $byte = socket_read($this->socket, 1);
        if ($byte === false) {
            return 0;
        }
        
        $byte = ord($byte);
        
        if ($byte === 0) {
            return 0;
        } elseif ($byte < 0x80) {
            return $byte;
        } elseif ($byte < 0xC0) {
            return (($byte & 0x7F) << 8) + ord(socket_read($this->socket, 1));
        } elseif ($byte < 0xE0) {
            $data = socket_read($this->socket, 2);
            return (($byte & 0x1F) << 16) + (ord($data[0]) << 8) + ord($data[1]);
        } elseif ($byte < 0xF0) {
            $data = socket_read($this->socket, 3);
            return (($byte & 0x0F) << 24) + (ord($data[0]) << 16) + (ord($data[1]) << 8) + ord($data[2]);
        } else {
            $data = socket_read($this->socket, 4);
            return (ord($data[0]) << 24) + (ord($data[1]) << 16) + (ord($data[2]) << 8) + ord($data[3]);
        }
    }

    /**
     * Encode length for socket transmission
     */
    private function encodeLength(int $length): string
    {
        if ($length < 0x80) {
            return chr($length);
        } elseif ($length < 0x4000) {
            return chr(0x80 | ($length >> 8)) . chr($length & 0xFF);
        } elseif ($length < 0x200000) {
            return chr(0xC0 | ($length >> 16)) . chr(($length >> 8) & 0xFF) . chr($length & 0xFF);
        } elseif ($length < 0x10000000) {
            return chr(0xE0 | ($length >> 24)) . chr(($length >> 16) & 0xFF) . chr(($length >> 8) & 0xFF) . chr($length & 0xFF);
        } else {
            return chr(0xF0) . chr(($length >> 24) & 0xFF) . chr(($length >> 16) & 0xFF) . chr(($length >> 8) & 0xFF) . chr($length & 0xFF);
        }
    }

    /**
     * Parse attributes from response
     */
    private function parseAttributes(string $data): array
    {
        $attributes = [];
        $offset = 0;
        
        while ($offset < strlen($data)) {
            $attr = '';
            while ($offset < strlen($data) && $data[$offset] !== '=') {
                $attr .= $data[$offset];
                $offset++;
            }
            
            if ($offset >= strlen($data)) {
                break;
            }
            
            $offset++; // Skip '='
            $key = '';
            while ($offset < strlen($data) && $data[$offset] !== '=') {
                $key .= $data[$offset];
                $offset++;
            }
            
            if ($offset < strlen($data)) {
                $offset++; // Skip '='
                $value = '';
                while ($offset < strlen($data) && $data[$offset] !== chr(0)) {
                    $value .= $data[$offset];
                    $offset++;
                }
                $attributes['=' . $key] = $value;
                $offset++; // Skip null terminator
            } else {
                $attributes['=' . $key] = '';
            }
        }
        
        return $attributes;
    }
}
