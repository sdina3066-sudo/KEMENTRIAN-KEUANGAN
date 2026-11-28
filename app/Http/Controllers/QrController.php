<?php

namespace App\Http\Controllers;

use App\Models\GallerySetting;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class QrController extends Controller
{
    /**
     * Detect the machine's active LAN / Wi-Fi IP on Windows
     */
    private function getLocalNetworkIp(): string
    {
        @exec('ipconfig', $lines);
        if (!empty($lines)) {
            $wifiFound = false;
            foreach ($lines as $line) {
                if (stripos($line, 'Wi-Fi') !== false || stripos($line, 'Wireless') !== false) {
                    $wifiFound = true;
                }
                if ($wifiFound && preg_match('/IPv4 Address[ .:]+([\d\.]+)/i', $line, $m)) {
                    return trim($m[1]);
                }
            }
            // Fallback: search for any non-virtualbox IP
            foreach ($lines as $line) {
                if (preg_match('/IPv4 Address[ .:]+([\d\.]+)/i', $line, $m)) {
                    $ip = trim($m[1]);
                    if ($ip !== '127.0.0.1' && !str_starts_with($ip, '192.168.56.')) {
                        return $ip;
                    }
                }
            }
        }
        return '127.0.0.1';
    }

    /**
     * Resolves the target URL for the QR Code.
     * Automatically replaces localhost / 127.0.0.1 with the actual LAN IP so mobile phones can access it.
     */
    private function resolveTargetUrl(Request $request): string
    {
        // 1. If explicit ?url= query parameter is passed
        if ($request->has('url') && !empty($request->get('url'))) {
            return $request->get('url');
        }

        // 2. If configured in admin gallery settings
        $configured = GallerySetting::get('gallery_qr_url');
        if (!empty($configured)) {
            return $configured;
        }

        // 3. Fallback to route('gallery.index')
        $url = route('gallery.index');
        $parsedHost = parse_url($url, PHP_URL_HOST);

        // If host is localhost or loopback, replace with detected Wi-Fi IP
        if ($parsedHost === 'localhost' || $parsedHost === '127.0.0.1' || $parsedHost === '10.20.0.20') {
            $lanIp = $this->getLocalNetworkIp();
            if ($lanIp !== '127.0.0.1') {
                $url = str_replace($parsedHost, $lanIp, $url);
            }
        }

        return $url;
    }

    public function show(Request $request)
    {
        $targetUrl = $this->resolveTargetUrl($request);
        $title = GallerySetting::get('gallery_title', 'KEUWUWUW');
        $lanIp = $this->getLocalNetworkIp();

        return view('pages.qrcode', compact('targetUrl', 'title', 'lanIp'));
    }

    public function image(Request $request): Response
    {
        $targetUrl = $this->resolveTargetUrl($request);
        $format = strtolower($request->get('format', 'png'));
        $isDownload = $request->boolean('download', false);

        if ($format === 'svg') {
            $options = new QROptions([
                'outputInterface' => QRMarkupSVG::class,
                'outputBase64' => false,
                'scale' => 8,
            ]);
            $qrContent = (new QRCode($options))->render($targetUrl);
            $contentType = 'image/svg+xml';
            $filename = 'KEUWUWUW_QR.svg';
        } else {
            $options = new QROptions([
                'outputInterface' => QRGdImagePNG::class,
                'outputBase64' => false,
                'scale' => 12,
            ]);
            $qrContent = (new QRCode($options))->render($targetUrl);
            $contentType = 'image/png';
            $filename = 'KEUWUWUW_QR.png';
        }

        $headers = [
            'Content-Type' => $contentType,
            'Cache-Control' => 'no-cache, must-revalidate',
        ];

        if ($isDownload) {
            $headers['Content-Disposition'] = "attachment; filename=\"{$filename}\"";
        } else {
            $headers['Content-Disposition'] = "inline; filename=\"{$filename}\"";
        }

        return response($qrContent, 200, $headers);
    }
}
