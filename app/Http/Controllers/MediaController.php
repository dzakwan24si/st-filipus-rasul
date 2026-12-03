<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\KasTransaction;
use App\Models\SiteSetting;
use App\Support\MediaStorage;
use Illuminate\Http\Response;

class MediaController extends Controller
{
    public function gallery(int $id)
    {
        $raw = GalleryItem::whereKey($id)->value('image');
        abort_if(! $raw, 404);

        return $this->serveRawOrRedirect($raw, true);
    }

    public function setting(string $key)
    {
        abort_unless(in_array($key, ['hero_image', 'about_image', 'pastor_image'], true), 404);

        $raw = SiteSetting::where('key', $key)->value('value');
        abort_if(! $raw, 404);

        return $this->serveRawOrRedirect($raw, true);
    }

    public function kasBukti(KasTransaction $kasTransaction)
    {
        abort_unless(auth()->user()?->canManageKas(), 403);
        abort_if(! $kasTransaction->bukti_transaksi, 404);

        return $this->serveRawOrRedirect($kasTransaction->bukti_transaksi, false);
    }

    private function serveRawOrRedirect(string $value, bool $isPublic)
    {
        if (preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/s', $value, $matches)) {
            $mime = $matches[1];
            $binary = base64_decode($matches[2], true);
            abort_if($binary === false, 404);

            $etag = '"' . md5($binary) . '"';
            if (request()->header('If-None-Match') === $etag) {
                return response('', 304);
            }

            return new Response($binary, 200, [
                'Content-Type' => $mime,
                'Content-Length' => (string) strlen($binary),
                'Cache-Control' => $isPublic ? 'public, max-age=86400' : 'private, max-age=3600',
                'ETag' => $etag,
            ]);
        }

        $url = MediaStorage::url($value);
        abort_if(! $url, 404);

        return redirect($url);
    }
}
