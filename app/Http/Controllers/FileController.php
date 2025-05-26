<?php

namespace App\Http\Controllers;

use App\Traits\AuthUser;
use Illuminate\Support\Facades\File;
use function Spatie\LaravelPdf\Support\pdf;

class FileController extends Controller
{
    use AuthUser;

    public function generatePdf(): void
    {
        $user = $this->authUser();

        $pdfName = 'rs-test-25-05.pdf';
        $pdfPath = storage_path('app/public/' . $pdfName);
        pdf()->view('dummy.invoice')->name($pdfName)->save($pdfPath);

        $user->addMedia($pdfPath)
             ->usingFileName($pdfName)
             ->usingName($pdfName)
             ->toMediaCollection('invoices');

        File::delete($pdfPath);

    }
}
