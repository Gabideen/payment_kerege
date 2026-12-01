<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class ArtisanRunnerController extends Controller
{
    /**
     * Whitelisted commands.
     *
     * The array key is the URL segment, the value is the artisan command
     * together with the arguments it is always executed with. Nothing outside
     * this list can be triggered over HTTP.
     */
    protected const COMMANDS = [
        'schedule:run' => [
            'command' => 'schedule:run',
            'arguments' => [],
        ],
        'queue:work' => [
            'command' => 'queue:work',
            'arguments' => [
                '--stop-when-empty' => true,
                '--tries' => 1,
                '--max-time' => 50,
            ],
        ],
        'cache:clear' => [
            'command' => 'cache:clear',
            'arguments' => [],
        ],
        'migrate' => [
            'command' => 'migrate',
            'arguments' => [
                '--force' => true,
            ],
        ],
    ];

    /**
     * Run a whitelisted artisan command.
     */
    public function run(Request $request, string $command): JsonResponse
    {
        $token = (string) config('artisan.run_token', '');
        $provided = (string) $request->query('token', '');

        // No token configured -> the route stays disabled.
        if ($token === '') {
            Log::warning('Artisan run rejected: ARTISAN_RUN_TOKEN is not configured');

            return response()->json([
                'success' => false,
                'message' => 'Artisan runner is disabled.',
            ], 404);
        }

        // Compare in constant time so the token cannot be brute forced.
        if ($provided === '' || ! hash_equals($token, $provided)) {
            Log::warning('Artisan run rejected: invalid token', [
                'command' => $command,
                'ip' => $request->ip(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid token.',
            ], 403);
        }

        $definition = self::COMMANDS[$command] ?? null;

        if ($definition === null) {
            return response()->json([
                'success' => false,
                'message' => 'Unknown command.',
                'allowed' => array_keys(self::COMMANDS),
            ], 404);
        }

        $exitCode = Artisan::call($definition['command'], $definition['arguments']);
        $output = trim(Artisan::output());

        Log::info('Artisan run via HTTP', [
            'command' => $definition['command'],
            'exit_code' => $exitCode,
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'success' => $exitCode === 0,
            'command' => $definition['command'],
            'exit_code' => $exitCode,
            'output' => $output,
        ]);
    }
}
