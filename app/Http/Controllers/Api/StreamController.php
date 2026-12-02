<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\Request;

class StreamController extends Controller
{
    public function status()
    {
        return response()->json([
            'realtime' => RealtimeBroadcaster::current(),
        ]);
    }

    public function events(Request $request)
    {
        $lastVersion = $request->query('last_version', '0');

        return response()->stream(function () use ($lastVersion) {
            $seen = (string) $lastVersion;
            $start = time();

            echo "retry: 2000\n\n";
            @ob_flush();
            @flush();

            while (! connection_aborted() && (time() - $start) < 20) {
                $current = RealtimeBroadcaster::current();
                $version = (string) ($current['version'] ?? '0');

                if ($version !== '0' && $version !== $seen) {
                    $seen = $version;
                    echo "event: marketplace\n";
                    echo 'data: '.json_encode($current)."\n\n";
                    @ob_flush();
                    @flush();
                } else {
                    echo ": heartbeat\n\n";
                    @ob_flush();
                    @flush();
                }

                sleep(1);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
