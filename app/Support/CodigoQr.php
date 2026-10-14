<?php

namespace App\Support;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class CodigoQr
{
    /** Devuelve el QR como SVG listo para incrustar en HTML. */
    public static function svg(string $texto, int $tamano = 256): string
    {
        $renderer = new ImageRenderer(new RendererStyle($tamano, 1), new SvgImageBackEnd());
        $svg = (new Writer($renderer))->writeString($texto);

        // Quita la declaracion XML inicial para poder incrustarlo en la pagina
        return preg_replace('/^<\?xml[^>]*\?' . '>\s*/', '', $svg);
    }
}
