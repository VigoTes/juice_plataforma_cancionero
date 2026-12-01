<?php

namespace App\Http\Controllers;

use App\Utils\Debug;
use App\Utils\MaracUtils;
use Illuminate\Http\Request;

class CssController extends Controller
{


  public function get_css(Request $request)
  {
    $html = view('CSS.mixer_css')->render();

    $html = str_replace(['<style>', '</style>'], '', $html);
    return response($html, 200)
      ->header('Content-Type', 'text/css')
      ->header('Cache-Control', 'public, max-age=31536000'); // 1 año
  }

  public function get_js(Request $request)
  {

    $html = view('CSS.mixer_javascript')->render();


    $html = str_replace(['<script>', '</script>'], '', $html);


    return response($html, 200)
      ->header('Content-Type', 'text/javascript')
      ->header('Cache-Control', 'public, max-age=31536000'); // 1 año
  }

  public function test_time()
  {
    $inicio = microtime(true);

    // tu función aquí
    MaracUtils::getComponentsCssVersion();
    MaracUtils::getComponentsJsVersion();

    $fin = microtime(true);
    $ms = round(($fin - $inicio) * 1000, 2);

    return "Duración: {$ms} ms";
  }
}
