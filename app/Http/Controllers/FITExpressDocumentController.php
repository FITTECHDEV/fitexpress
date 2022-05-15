<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class FITExpressDocumentController extends Controller
{
    function __construct()
    {
        $this->middleware(['IsActive', 'auth']);

    }

    public function uploadLocalFilesAzure()
    {

    try{

        $files = File::allFiles(public_path().'/invoices/');

            foreach ($files as $key => $file) {
                $ext = $file->getExtension();
                $name = $file->getFilename();

                $new_file_name = basename($name, '.'.$ext).'-Receipt.'.$ext;
                $storage_path = 'KE-UPS/Receipt/'.$new_file_name;
                Storage::disk('azure')->put($storage_path,  file_get_contents($file));

                // File::delete(public_path().'/labels/'.$name);
            }

            dd('Migration Complete');


        }catch(Exception $e){
            dd($e);
        }
    }
}
