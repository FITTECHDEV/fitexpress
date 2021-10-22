<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class ShipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('shipment.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('shipment.create-shipment');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = $request->validate([
            "shipFromName"=> "required|min:3|string",
            "shipFromAttentionName" => '',
            "shipFromCountryOrTerritory" => "required",
            "shipFromPhoneNumber" => "required",
            "shipFromAddressLine" => "required",
            "shipFromCity" => "required",
            "shipToName" => "required",
            "shipToAttentionName" => '',
            "shipToCountryOrTerritory" => "required",
            "shipToPhoneNumber" => "required",
            "shipToAddressLine" => "required",
            "shipToCity" => "required",
            "packageType" => "required",
            "packageWeight" => "required",
            "packageLength" => "required",
            "packageWidth" => "required",
            "packageHeight" => "required",

            "shippersVATNo" => "required",
            "shipperAccountNumber" => "required",
            "shipFromPostalCode" => "required",
            "receiversAccountNumber" => "required",
            "receiversVATNo"=> "required",
            "shipToPostalCode" => "required",
            // "serviceLevel" => "required"
        ]);

        // if ($validator->fails()) {

        //     if($request->ajax())
        //     {
        //         return response()->json(array(
        //             'success' => false,
        //             'message' => 'The given data was invalid.!',
        //             'errors' => $validator->getMessageBag()->toArray()
        //         ), 422);
        //     }
        //     $this->throwValidationException($request, $validator);
        // }

        // Start shipment
        $shipment = new \Ups\Entity\Shipment;

        // Set shipper
        $shipper = $shipment->getShipper();
        $shipper->setShipperNumber(env('SHIPPER_NUMBER', '9W376F'));
        $shipper->setName('Freight In Time');
        $shipper->setCompanyName('Freight In Time');
        $shipper->setAttentionName('Freight In Time');
        $shipperAddress = $shipper->getAddress();
        $shipperAddress->setAddressLine1('El Dama Park, Peponi Road');
        $shipperAddress->setPostalCode('00100');
        $shipperAddress->setCity('Nairobi');
        // $shipperAddress->setStateProvinceCode(''); // required in US
        $shipperAddress->setCountryCode('KE');
        $shipper->setAddress($shipperAddress);
        // $shipper->setEmailAddress('');
        $shipper->setPhoneNumber('072666826');
        $shipment->setShipper($shipper);

        // To address
        $address = new \Ups\Entity\Address();
        $address->setAddressLine1($request->shipToAddressLine);
        $address->setPostalCode('00100');
        $address->setCity($request->shipToCity);
        $address->setStateProvinceCode('');  // Required in US
        $address->setCountryCode($request->shipToCountryOrTerritory);
        $shipTo = new \Ups\Entity\ShipTo();
        $shipTo->setAddress($address);
        $shipTo->setCompanyName($request->shipToName);
        $shipTo->setAttentionName($request->shipToName);
        // $shipTo->setEmailAddress('');
        $shipTo->setPhoneNumber($request->shipToPhoneNumber);
        $shipment->setShipTo($shipTo);

        // From address
        $address = new \Ups\Entity\Address();
        $address->setAddressLine1($request->shipFromAddressLine);
        $address->setPostalCode('00100');
        $address->setCity($request->shipFromCity);
        $address->setStateProvinceCode('');
        $address->setCountryCode($request->shipFromCountryOrTerritory);
        $shipFrom = new \Ups\Entity\ShipFrom();
        $shipFrom->setAddress($address);
        $shipFrom->setName($request->shipFromName);
        // $shipFrom->setAttentionName($shipFrom->getName());
        $shipFrom->setCompanyName($shipFrom->getName());
        // $shipFrom->setEmailAddress('');
        $shipFrom->setPhoneNumber($request->shipFromPhoneNumber);
        $shipment->setShipFrom($shipFrom);

        // Sold to
        // $address = new \Ups\Entity\Address();
        // $address->setAddressLine1('XX');
        // $address->setPostalCode('XX');
        // $address->setCity('XX');
        // $address->setCountryCode('XX');
        // $address->setStateProvinceCode('XX');
        // $soldTo = new \Ups\Entity\SoldTo;
        // $soldTo->setAddress($address);
        // $soldTo->setAttentionName('XX');
        // $soldTo->setCompanyName($soldTo->getAttentionName());
        // $soldTo->setEmailAddress('XX');
        // $soldTo->setPhoneNumber('XX');
        // $shipment->setSoldTo($soldTo);

        // Set service
        $service = new \Ups\Entity\Service;
        $service->setCode('65');
        $service->setDescription($service->getName());
        $shipment->setService($service);

        // // Mark as a return (if return)
        // if ($return) {
        //     $returnService = new \Ups\Entity\ReturnService;
        //     $returnService->setCode(\Ups\Entity\ReturnService::PRINT_RETURN_LABEL_PRL);
        //     $shipment->setReturnService($returnService);
        // }

        // Set description
        $shipment->setDescription('Small Package');

        // Add Package
        $package = new \Ups\Entity\Package();
        $package->getPackagingType()->setCode(\Ups\Entity\PackagingType::PT_PACKAGE);
        $package->getPackageWeight()->setWeight($request->packageWeight);
        $unit = new \Ups\Entity\UnitOfMeasurement;
        $unit->setCode(\Ups\Entity\UnitOfMeasurement::UOM_KGS);
        $package->getPackageWeight()->setUnitOfMeasurement($unit);

        // Set Package Service Options
        // $packageServiceOptions = new \Ups\Entity\PackageServiceOptions();
        // $packageServiceOptions->setShipperReleaseIndicator(true);
        // $package->setPackageServiceOptions($packageServiceOptions);

        // Set dimensions
        $dimensions = new \Ups\Entity\Dimensions();
        $dimensions->setHeight($request->packageHeight);
        $dimensions->setWidth($request->packageWidth);
        $dimensions->setLength($request->packageLength);
        $unit = new \Ups\Entity\UnitOfMeasurement;
        $unit->setCode(\Ups\Entity\UnitOfMeasurement::UOM_CM);
        $dimensions->setUnitOfMeasurement($unit);
        $package->setDimensions($dimensions);

        // Add descriptions because it is a package
        $package->setDescription('Small Package');

        // Add this package
        $shipment->addPackage($package);

        // Set Reference Number
        // $referenceNumber = new \Ups\Entity\ReferenceNumber;
        // if ($return) {
        //     $referenceNumber->setCode(\Ups\Entity\ReferenceNumber::CODE_RETURN_AUTHORIZATION_NUMBER);
        //     $referenceNumber->setValue($return_id);
        // } else {
        //     $referenceNumber->setCode(\Ups\Entity\ReferenceNumber::CODE_INVOICE_NUMBER);
        //     $referenceNumber->setValue($order_id);
        // }
        // $shipment->setReferenceNumber($referenceNumber);

        // Set payment information
        $shipment->setPaymentInformation(new \Ups\Entity\PaymentInformation('prepaid', (object)array('AccountNumber' => env('SHIPPER_ACCOUNT_NUMBER'))));

        // Ask for negotiated rates (optional)
        // $rateInformation = new \Ups\Entity\RateInformation;
        // $rateInformation->setNegotiatedRatesIndicator(1);
        // $shipment->setRateInformation($rateInformation);

        // Get shipment info
        try {

            $api = new \Ups\Shipping(env('UPS_ACCESS_KEY'), env('UPS_USER_ID'), env('UPS_PASSWORD'), env('UPS_SANDBOX'));

            $confirm = $api->confirm(\Ups\Shipping::REQ_NONVALIDATE, $shipment);
            var_dump($confirm); // Confirm holds the digest you need to accept the result
            // store shipment
            $shipped = new Shipment();
            $shipped->ShipFromName  = $request->shipFromName;
            $shipped->ShipFromAttentionName  = $request->shipFromAttentionName;
            $shipped->ShipFromCountryOrTerritory  = $request->shipFromCountryOrTerritory;
            $shipped->ShipFromPhoneNumber  = $request->shipFromPhoneNumber;
            $shipped->ShipFromAddressLine  = $request->shipFromAddressLine;
            $shipped->ShipFromCity  = $request->shipFromCity;
            $shipped->ShipToName  = $request->shipToName;
            $shipped->ShipToAttentionName  = $request->shipToAttentionName;
            $shipped->ShipToCountryOrTerritory  = $request->shipToCountryOrTerritory;
            $shipped->ShipToPhoneNumber  = $request->shipToPhoneNumber;
            $shipped->ShipToAddressLine  = $request->shipToAddressLine;
            $shipped->ShipToCity  = $request->shipToCity;
            $shipped->PackageType  = $request->packageType;
            $shipped->PackageWeight  = $request->packageWeight;
            $shipped->PackageLength  = $request->packageLength;
            $shipped->PackageWidth  = $request->packageWidth;
            $shipped->PackageHeight  = $request->packageHeight;
            $shipped->Status  = "1";

            $shipped->ShipmentDigest = $confirm->ShipmentDigest;


            if ($confirm) {
                $accept = $api->accept($confirm->ShipmentDigest);
                // var_dump($accept); // Accept holds the label and additional information

            // save shipment number
            $shipped->ShipmentIdentificationNumber = $accept->ShipmentIdentificationNumber;
            $shipped->TrackingNumber = $accept->PackageResults->TrackingNumber;
            // $shipped->GraphicImage = $accept->PackageResults->LabelImage->GraphicImage;
            $shipped->HTMLImage = $accept->PackageResults->LabelImage->HTMLImage;

            }

            // generate label
            $label_file = $request->shipToName.".gif"; //label name
            $base64_string = $accept->PackageResults->LabelImage->GraphicImage; //label string
            $ifp = fopen($label_file, 'wb'); //file
            fwrite($ifp, base64_decode($base64_string));//create fiel
            // store the file in the labels folder
            File::move($label_file , 'labels/'.$label_file);
            fclose($ifp); //close the file

            // save label
            $shipped->GraphicImage = $label_file;


            $shipped ->save();

            Alert::success('Shipment Created Successfully!!');


            // return response()->json(['success' => true, 'message' => $confirm->Response->ResponseStatusDescription]);

        } catch (\Exception $e) {
        //    var_dump($e);
            // session()->put('error',$e->getMessage());
            return response()->json(['success'=>false,'error' => $e->getMessage()], 200);
            // return redirect('/shipment/create')->withError($e->getMessage())->withInput();
        }



        return response()->json(['success'=>true,'data' => $confirm], 200);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function show(Shipment $shipment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function edit(Shipment $shipment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Shipment $shipment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Shipment  $shipment
     * @return \Illuminate\Http\Response
     */
    public function destroy(Shipment $shipment)
    {
        //
    }
}
