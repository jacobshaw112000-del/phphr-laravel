<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;

class SyncZKAttendance extends Command
{
    protected $signature = 'attendance:sync';

    protected $description = 'Sync attendance from ZKTime MDB database';

    public function handle()
    {
        $mdbPath = "C:\\zktime\\att2000.mdb";

        $connectionString = "Driver={Microsoft Access Driver (*.mdb, *.accdb)};Dbq=$mdbPath;";

        $conn = odbc_connect($connectionString, '', '');

        if (!file_exists($mdbPath)) {
    $this->error("MDB file not found at: " . $mdbPath);
    return;
}

        $query = "SELECT USERID, CHECKTIME, CHECKTYPE FROM CHECKINOUT";
        $result = odbc_exec($conn, $query);

        $inserted = 0;
        $skipped = 0;

        while ($row = odbc_fetch_array($result)) {

    $machineUserId = $row['USERID'];
    $punchTime = date('Y-m-d H:i:s', strtotime($row['CHECKTIME']));
    $punchType = $row['CHECKTYPE'];

    $employee = Employee::where('machine_user_id', $machineUserId)->first();

    if (!$employee) {
        $skipped++;
        continue;
    }

    $exists = DB::table('attendance_logs')
        ->where('employee_id', $employee->id)
        ->where('punch_time', $punchTime)
        ->exists();

    if (!$exists) {
        DB::table('attendance_logs')->insert([
            'employee_id' => $employee->id,
            'machine_user_id' => $machineUserId,
            'punch_time' => $punchTime,
            'punch_type' => $punchType
        ]);

        $inserted++;
    }
}

        odbc_close($conn);

        $this->info("Inserted: $inserted");
        $this->info("Skipped: $skipped");
        \Artisan::call('attendance:summary');
        $this->info('Attendance synced successfully');
    }
}