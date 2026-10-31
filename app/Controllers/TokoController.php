<?php

namespace App\Controllers;

/**
 * Induk semua controller Calanjar Store: memuat helper bersama
 * (url, form, toko) supaya bisa dipakai di semua view.
 */
abstract class TokoController extends BaseController
{
    protected $helpers = ['url', 'form', 'toko'];
}
