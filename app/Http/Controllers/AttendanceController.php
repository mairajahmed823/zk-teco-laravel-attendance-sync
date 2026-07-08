<?php

namespace App\Http\Controllers;

// use App\Models\AttendanceLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index()
    {
        $logs = DB::table('tbl_attendance_logs')->orderByDesc('id')->get();
        // dd($logs);
        return view('zk.index', compact('logs'));
    }

    public function sync()
    {

        $ip = '192.160.7.20';
        $port = 4280;

        $zk = new \CodingLibs\ZktecoPhp\Libs\ZKTeco($ip, $port);

        try {

            $zk->connect();

            $rows = $zk->getAttendances();
            // dd($rows); die;
            $inserted = 0;                

            $lastLog = DB::table('tbl_attendance_logs')->orderBy('date_time', 'desc')->first();

            $lastDateTime = $lastLog ? $lastLog->date_time : null;

            foreach ($rows as $r) {
                $emp        = $r['user_id'];
                $checktime  = $r['record_time'];
                $location_id = $r['device_ip'];
                $datetime    = date('Y-m-d H:i:s', strtotime($checktime));
                $date       = date('Y-m-d', strtotime($checktime));

                if ($lastDateTime === null) {
                    DB::table('tbl_attendance_logs')->insert([
                        'emp_code'    => $emp,
                        'date_time'   => $datetime,
                        'attendance_date' => $date,
                        'location_id' => $location_id,
                        'created_at'  => now(),
                    ]);
                    $inserted++;
                } elseif ($datetime > $lastDateTime) {
                    DB::table('tbl_attendance_logs')->insert([
                        'emp_code'    => $emp,
                        'date_time'   => $datetime,
                        'attendance_date' => $date,
                        'location_id' => $location_id,
                        'created_at'  => now(),
                    ]);
                    $inserted++;
                }
            }

            $zk->disconnect();

            return redirect()->back()->with('success', "Synced: {$inserted} new records. Total fetched: " . count($rows));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', "Error: " . $e->getMessage());
        }
    }
}
