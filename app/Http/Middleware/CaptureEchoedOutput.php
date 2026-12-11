<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Many controllers print their result (`echo json_encode($result);`) instead of
 * returning it. On Laravel 8 / Symfony 5 that was tolerated: PHP sent the echoed
 * body first and Response::sendHeaders() silently skipped the headers. Since
 * Symfony 7, sendHeaders() still calls header() for the status line when
 * output was already sent, which raises "headers already sent" and turns every
 * such request into a logged error (and a broken 500 on PHP-FPM / Apache).
 *
 * This middleware buffers whatever the request prints and puts it in the
 * response body, so headers and body are sent in the right order. The content
 * reaching the browser is the same as before.
 */
class CaptureEchoedOutput
{
    public function handle(Request $request, Closure $next)
    {
        $level = ob_get_level();
        ob_start();

        try {
            $response = $next($request);
        } finally {
            $echoed = '';
            while (ob_get_level() > $level) {
                $echoed = ob_get_clean().$echoed;
            }
        }

        if ($echoed === '' || $echoed === false) {
            return $response;
        }

        // Files and streams are sent after this middleware returns; keep the
        // printed text in front of them exactly as PHP would have done.
        if ($response instanceof BinaryFileResponse || $response instanceof StreamedResponse) {
            echo $echoed;

            return $response;
        }

        $response->setContent($echoed.$response->getContent());

        return $response;
    }
}
