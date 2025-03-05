<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Purchase;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class DownloadController extends Controller
{
    public function csv(Request $request)
{
    $response = new StreamedResponse(function () {
        $handle = fopen('php://output', 'w');

        // Define CSV headers including all related fields
        fputcsv($handle, [
            'Car ID', 'Fuel Type', 'Price', 'VAT Price',
            'Trim Level ID', 'Trim Level Name', 'Trim Base Price', 'Trim Allestimento', 'Trim VAT Price',
            'Production ID', 'Production Name', 'Production Color',
            'Transmission ID', 'Transmission Name'
        ]);

        // Fetch all cars with full relationship details
        $cars = Car::with(['trimLevel', 'production', 'transmission'])->get();

        foreach ($cars as $car) {
            fputcsv($handle, [
                // Car details
                $car->id,
                $car->fuel_type,
                $car->price,
                $car->vat_price,

                // Trim Level details
                $car->trimLevel->id ?? 'N/A',
                $car->trimLevel->name ?? 'N/A',
                $car->trimLevel->base_price ?? 'N/A',
                $car->trimLevel->allestimento ?? 'N/A',
                $car->trimLevel->vat_price ?? 'N/A',

                // Production details
                $car->production->id ?? 'N/A',
                $car->production->name ?? 'N/A',
                $car->production->color ?? 'N/A',

                // Transmission details
                $car->transmission->id ?? 'N/A',
                $car->transmission->name ?? 'N/A'
            ]);
        }

        fclose($handle);
    });

    // Set headers for CSV file download
    $response->headers->set('Content-Type', 'text/csv');
    $response->headers->set('Content-Disposition', 'attachment; filename="cars.csv"');

    return $response;
}

public function purchaseCsv()
{
    $fileName = 'purchases.csv';
    $filePath = storage_path('app/' . $fileName);

    // Open file for writing
    $handle = fopen($filePath, 'w');

    // Define CSV headers
    fputcsv($handle, [
        'Purchase ID', 'Car Model', 'Reference Number', 'Purchase Invoice Number', 'Purchase Invoice Date', 'Paid', 'Status', 'Deference',

        // Interior Color (from productions table)
        'Interior Color ID', 'Interior Color Name',

        // Dealer Info (from users table)
        'Dealer ID', 'Dealer Name', 'Dealer Email',

        // Trim Level Details
        'Trim Level ID', 'Trim Name', 'Trim Base Price', 'Trim Allestimento', 'Trim VAT Price',

        // Car Details
        'Car ID', 'Fuel Type', 'Car Price', 'Car VAT Price'
    ]);

    // Fetch all purchases with relationships
    $purchases = Purchase::with(['production', 'dealer', 'trimLevel', 'car'])->get();

    foreach ($purchases as $purchase) {
        fputcsv($handle, [
            // Purchase details
            $purchase->id,
            $purchase->car_model,
            $purchase->reference_number,
            $purchase->purchase_invoice_number,
            $purchase->purchase_invoice_date,
            $purchase->paid,
            $purchase->status,
            $purchase->deference,

            // Interior Color details (from productions table)
            optional($purchase->production)->id ?? 'N/A',
            optional($purchase->production)->name ?? 'N/A',

            // Dealer details (from users table)
            optional($purchase->dealer)->id ?? 'N/A',
            optional($purchase->dealer)->name ?? 'N/A',
            optional($purchase->dealer)->email ?? 'N/A',

            // Trim Level details
            optional($purchase->trimLevel)->id ?? 'N/A',
            optional($purchase->trimLevel)->name ?? 'N/A',
            optional($purchase->trimLevel)->base_price ?? 'N/A',
            optional($purchase->trimLevel)->allestimento ?? 'N/A',
            optional($purchase->trimLevel)->vat_price ?? 'N/A',

            // Car details
            optional($purchase->car)->id ?? 'N/A',
            optional($purchase->car)->fuel_type ?? 'N/A',
            optional($purchase->car)->price ?? 'N/A',
            optional($purchase->car)->vat_price ?? 'N/A'
        ]);
    }

    fclose($handle);

    // Return file for download
    return response()->download($filePath)->deleteFileAfterSend(true);
}
        
}
