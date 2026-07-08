<?php
namespace App\Services;

use CodingLibs\ZktecoPhp\Libs\ZKTeco; // package class

class ZkService
{
    protected $zk;

    public function __construct(string $ip, int $port = 4370, int $password = 0)
    {
        // simple construct — the library accepts (ip, port)
        $this->zk = new Zkteco($ip, $port);
    }

    public function connect()
    {
        return $this->zk->connect();
    }

    public function disconnect()
    {
        return $this->zk->disconnect();
    }

    public function getAttendances()
    {
        // returns array of raw attendance rows (format depends on device / lib)
        return $this->zk->getAttendances();
    }
}
