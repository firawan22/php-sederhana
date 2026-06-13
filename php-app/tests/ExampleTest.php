<?php

// Wajib dipanggil di PHP Native agar class dari vendor/dependency bisa terbaca
require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function testBasicAssertion()
    {
        // Pengujian sederhana memastikan pipeline berjalan mulus
        $this->assertTrue(true, "Aplikasi berjalan dengan baik.");
    }
}