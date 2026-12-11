<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ExceptionLog extends Model
{
    protected $fillable = [
        'user_id',
        'exception',
        'location',
        'message',
        'file',
        'line',
        'method',
        'url',
        'ip',
        'trace',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(\Throwable $e, ?string $location = null): void
    {
        try {
            $request = Analytic::currentRequest();

            self::create([
                'user_id'   => Auth::id(),
                'exception' => get_class($e),
                'location'  => $location ?? $request?->route()?->getActionName() ?? 'console',
                'message'   => $e->getMessage() !== '' ? $e->getMessage() : get_class($e),
                'file'      => str_replace(base_path() . DIRECTORY_SEPARATOR, '', $e->getFile()),
                'line'      => $e->getLine(),
                'method'    => $request?->method(),
                'url'       => $request?->fullUrl(),
                'ip'        => $request?->ip(),
                'trace'     => substr($e->getTraceAsString(), 0, 10000),
            ]);
        } catch (\Throwable $inner) {
            Log::error('No se pudo guardar la excepción en exception_logs: ' . $inner->getMessage());
        }
    }
}
