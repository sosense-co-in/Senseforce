<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TestSMTPController extends Controller
{
    public function testConnection()
    {
        try {
            $host = config('mail.mailers.smtp.host');
            $port = config('mail.mailers.smtp.port');
            $encryption = config('mail.mailers.smtp.encryption');
            $username = config('mail.mailers.smtp.username');
            $password = config('mail.mailers.smtp.password');

            // Test basic socket connection
            $connection = @fsockopen($host, $port, $errno, $errstr, 10);
            if (!$connection) {
                Log::error("SMTP Connection failed: $errstr ($errno)");
                return response()->json([
                    'success' => false,
                    'message' => "Connection failed: $errstr ($errno)"
                ]);
            }

            // Test SMTP handshake
            $response = fgets($connection);
            if (substr($response, 0, 3) !== '220') {
                Log::error("SMTP Handshake failed: $response");
                return response()->json([
                    'success' => false,
                    'message' => 'SMTP handshake failed'
                ]);
            }

            // Send EHLO command
            fputs($connection, "EHLO " . config('app.name') . "\r\n");
            $response = fgets($connection);
            if (substr($response, 0, 3) !== '250') {
                Log::error("SMTP EHLO failed: $response");
                return response()->json([
                    'success' => false,
                    'message' => 'SMTP EHLO command failed'
                ]);
            }

            fclose($connection);
            Log::info('SMTP connection test successful');
            
            return response()->json([
                'success' => true,
                'message' => 'SMTP connection test successful',
                'config' => [
                    'host' => $host,
                    'port' => $port,
                    'encryption' => $encryption
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('SMTP test error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}